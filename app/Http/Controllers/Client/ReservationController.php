<?php

namespace App\Http\Controllers\Client;
use App\Http\Controllers\Controller;
use App\Models\Annonce;
use App\Models\EvaluationPartenaire;
use App\Models\Partenaire;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * CU4 · BF-09, BF-10, BF-14 · RG9 à RG14
 * Propriétaire : Ilyass
 */
class ReservationController extends Controller
{
    /** GET /client/reservations — Mes réservations */
    public function index(): View
    {
        // La réservation se fait depuis la fiche de l'annonce (calendrier) : cette page liste seulement les réservations
        $reservations = $this->reservationsDuClient();

        return view('client.reservations', [
            'titre'        => 'Mes réservations',
            'reservations' => $reservations,
            'revision'     => $this->revision($reservations),
        ]);
    }

    /** GET /api/client/reservations — Actualiser les statuts sans recharger la page */
    public function actualiser(): JsonResponse
    {
        $reservations = $this->reservationsDuClient();

        return response()->json([
            'revision' => $this->revision($reservations),
            'html' => view('client.partials.liste-reservations', [
                'reservations' => $reservations,
            ])->render(),
        ]);
    }


    /** POST /api/client/reservations/montant — Calcul du montant (RG11) */
    public function calculerMontant(Request $request): JsonResponse
    {
        $data = $this->valider($request);
        $annonce = Annonce::findOrFail($data['id_annonce']);
        $livraison = (bool) ($data['avec_livraison'] ?? false);

        if ($this->partenaireBloque($annonce)) {
            return $this->erreur422('id_annonce', "Cette annonce n'est plus disponible.");
        }

        if ($livraison && ! $annonce->livraison_possible) {
            return $this->erreur422('avec_livraison', 'Livraison non proposée pour cet objet.');
        }

        if ($message = $this->dureeRefusee($annonce, $data)) {
            return $this->erreur422('date_fin', $message);
        }

        return response()->json(['ok' => true] + $this->detail(
            $annonce, $data['date_debut'], $data['date_fin'], $livraison
        ));
    }

    /** POST /api/client/reservations — Demande de réservation */
    public function enregistrer(Request $request): JsonResponse
    {
        $data = $this->valider($request);
        $annonce = Annonce::findOrFail($data['id_annonce']);
        $livraison = (bool) ($data['avec_livraison'] ?? false);

        // RG3 : les annonces d'un partenaire bloqué sont masquées, on ne peut donc pas les réserver
        if ($this->partenaireBloque($annonce)) {
            return $this->erreur422('id_annonce', "Cette annonce n'est plus disponible.");
        }

        // Durée de location selon le matériel : minimum et maximum fixés pour la catégorie
        if ($message = $this->dureeRefusee($annonce, $data)) {
            return $this->erreur422('date_fin', $message);
        }

        $detail = $this->detail($annonce, $data['date_debut'], $data['date_fin'], $livraison);

        try {
            // Transaction + verrou sur l'annonce : deux demandes envoyées en même temps passent
            // l'une après l'autre, et le trigger RG9 voit donc la première (aucune double réservation)
            $reservation = DB::transaction(function () use ($annonce, $data, $livraison, $detail) {
                Annonce::where('id_annonce', $annonce->id_annonce)->lockForUpdate()->first();

                return Reservation::create([
                    'id_client'          => Auth::guard('client')->id(),
                    'id_annonce'         => $annonce->id_annonce,
                    'date_debut'         => $data['date_debut'],
                    'date_fin'           => $data['date_fin'],
                    'avec_livraison'     => $livraison,
                    'frais_livraison'    => $detail['frais_livraison'],
                    'prix_jour_applique' => $annonce->prix_jour,
                    'statut'             => Reservation::STATUT_EN_ATTENTE,
                ]);
            });
        } catch (QueryException $e) {
            // 45000 = règle métier refusée par un trigger (RG9, RG10, RG13, BF-30)
            if (($e->errorInfo[0] ?? null) === '45000') {
                return $this->erreur422('dates', $e->errorInfo[2]);
            }
            throw $e;
        }

        return response()->json([
            'ok'             => true,
            'id_reservation' => $reservation->id_reservation,
            'statut'         => Reservation::STATUT_EN_ATTENTE,
        ] + $detail, 201);
    }

    /** POST /api/client/reservations/{id}/annuler — Annuler une réservation */
    public function annuler(Request $request, string $id): JsonResponse
    {$reservation = Reservation::find($id);

        if (! $reservation) {
            return response()->json(['message' => 'Réservation introuvable.'], 404);
        }

        if ($reservation->id_client !== Auth::guard('client')->id()) {
            return response()->json(['message' => 'Accès refusé.'], 403);
        }

        // 8.1 : une demande en attente, ou une réservation confirmée dont la location n'a pas commencé
        if (! $reservation->peutEtreAnnulee()) {
            $message = $reservation->statut === Reservation::STATUT_CONFIRMEE
                ? 'La location a déjà commencé : elle ne peut plus être annulée.'
                : 'Cette réservation ne peut plus être annulée.';

            return $this->erreur422('statut', $message);
        }

        $reservation->statut = Reservation::STATUT_ANNULEE;
        $reservation->save();

        return response()->json(['ok' => true, 'statut' => Reservation::STATUT_ANNULEE]);
    }
    /** Message si le nombre de jours ne respecte pas la durée de la catégorie de l'annonce, sinon null */
    private function dureeRefusee(Annonce $annonce, array $data): ?string
    {
        $jours = (int) Carbon::parse($data['date_debut'])->diffInDays(Carbon::parse($data['date_fin']), true) + 1;

        return $annonce->categorie?->erreurDuree($jours);
    }

    /** Règles de validation communes au calcul et à l'enregistrement */
    private function valider(Request $request): array
    {
        return $request->validate([
            'id_annonce'     => 'required|integer|exists:ANNONCE,id_annonce',
            'date_debut'     => 'required|date|after_or_equal:today',
            'date_fin'       => 'required|date|after_or_equal:date_debut',
            'avec_livraison' => 'sometimes|boolean',
        ]);
    }

    /** Montant selon RG11 : (nb jours) × prix du jour + frais de livraison */
    private function detail(Annonce $annonce, string $debut, string $fin, bool $livraison): array
    {
        $nbJours = (int) Carbon::parse($debut)->diffInDays(Carbon::parse($fin), true) + 1;
        $frais   = $livraison ? (float) $annonce->tarif_livraison : 0.0;
        $prix    = (float) $annonce->prix_jour;

        return [
            'nb_jours'        => $nbJours,
            'prix_jour'       => $prix,
            'frais_livraison' => $frais,
            'montant_total'   => round($nbJours * $prix + $frais, 2),
        ];
    }
    /** RG3 : le partenaire de l'annonce a été bloqué par l'administrateur */
    private function partenaireBloque(Annonce $annonce): bool
    {
        return $annonce->partenaire?->statut_compte === Partenaire::STATUT_BLOQUE;
    }

    private function erreur422(string $champ, string $message): JsonResponse
    {
        return response()->json([
            'message' => $message,
            'errors'  => [$champ => [$message]],
        ], 422);
    }

    private function reservationsDuClient()
    {
        return Reservation::with([
            'annonce.photos' => fn ($requete) => $requete
                ->orderByDesc('est_principale')
                ->orderBy('num_photo'),
            'evaluationPartenaire' => fn ($requete) => $requete
                ->where('statut_publication', EvaluationPartenaire::PUBLICATION_PUBLIE),
        ])
            ->where('id_client', Auth::guard('client')->id())
            ->orderByDesc('date_demande')
            ->get();
    }

    private function revision($reservations): string
    {
        return $reservations
            ->map(fn (Reservation $reservation) => implode(':', [
                $reservation->id_reservation,
                $reservation->statut,
                $reservation->evaluationPartenaire?->id_eval_partenaire ?? '',
            ]))
            ->implode('|');
    }
}

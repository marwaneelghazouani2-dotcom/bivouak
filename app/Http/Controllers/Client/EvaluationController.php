<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\EvaluationClient;
use App\Models\Reservation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * CU6 · BF-12 · RG19, RG20
 * Propriétaire : Lamiae
 */
class EvaluationController extends Controller
{
    /** GET /client/evaluations — Évaluations à donner */
    public function index(): View
    {
        return view('client.evaluations', [
            'titre' => 'Évaluations à donner',
            'reservations' => Reservation::query()
                ->where('id_client', auth('client')->id())
                ->where('statut', Reservation::STATUT_TERMINEE)
                ->whereDoesntHave('evaluationClient')
                ->with('annonce')
                ->orderByDesc('date_fin')
                ->get(),
        ]);
    }

    /** GET /client/evaluations/{reservationId} — Évaluer la location */
    public function formulaire(string $reservationId): View
    {
        $reservation = Reservation::query()
            ->with('annonce.partenaire')
            ->where('id_client', auth('client')->id())
            ->findOrFail($reservationId);

        abort_unless($reservation->statut === Reservation::STATUT_TERMINEE, 403, 'La réservation doit être terminée pour être évaluée.');
        abort_if(
            EvaluationClient::query()->where('id_reservation', $reservation->id_reservation)->exists(),
            409,
            'Cette réservation a déjà été évaluée.'
        );

        return view('client.evaluation', [
            'titre' => 'Évaluer la location',
            'reservation' => $reservation,
            'criteresObjet' => self::criteresObjet($reservation->annonce->categorie?->libelle),
        ]);
    }

    public static function criteresObjet(?string $categorie): array
    {
        $categorie = mb_strtolower($categorie ?? '');
        if (str_contains($categorie, 'tente') || str_contains($categorie, 'camping')) {
            return ['Propreté', 'État des accessoires', 'Facilité de montage', 'Qualité générale'];
        }
        if (str_contains($categorie, 'vélo') || str_contains($categorie, 'cycl')) {
            return ['État des freins', 'État des pneus', 'Fonctionnement des vitesses', 'Équipement fourni'];
        }
        if (str_contains($categorie, 'naut') || str_contains($categorie, 'kayak') || str_contains($categorie, 'paddle')) {
            return ['Étanchéité', 'État des pagaies', 'Sécurité', 'Accessoires fournis'];
        }
        if (str_contains($categorie, 'hiver') || str_contains($categorie, 'ski')) {
            return ['État des fixations', 'Qualité des semelles', 'Équipement de sécurité', 'Nettoyage'];
        }

        return ['État général', 'Propreté', 'Conformité à l’annonce', 'Accessoires fournis'];
    }

    /** POST /api/client/evaluations — Enregistrer une évaluation */
    public function enregistrer(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_reservation' => ['required', 'integer', 'min:1'],
            'note_objet' => ['required', 'integer', 'between:1,5'],
            'note_partenaire' => ['required', 'integer', 'between:1,5'],
            'criteres_objet' => ['nullable', 'array'],
            'criteres_objet.*' => ['nullable', 'integer', 'between:1,5'],
            'criteres_partenaire' => ['nullable', 'array'],
            'criteres_partenaire.*' => ['nullable', 'integer', 'between:1,5'],
            'commentaire' => ['nullable', 'string', 'max:5000'],
        ]);

        DB::transaction(function () use ($validated): void {
            $reservation = Reservation::query()
                ->where('id_client', auth('client')->id())
                ->lockForUpdate()
                ->findOrFail($validated['id_reservation']);

            abort_unless($reservation->statut === Reservation::STATUT_TERMINEE, 403, 'La réservation doit être terminée pour être évaluée.');

            if (EvaluationClient::query()->where('id_reservation', $reservation->id_reservation)->exists()) {
                throw ValidationException::withMessages([
                    'id_reservation' => 'Cette réservation a déjà été évaluée.',
                ]);
            }

            EvaluationClient::query()->create([
                'id_reservation' => $reservation->id_reservation,
                'note_objet' => $validated['note_objet'],
                'note_partenaire' => $validated['note_partenaire'],
                'criteres_objet' => $validated['criteres_objet'] ?? null,
                'criteres_partenaire' => $validated['criteres_partenaire'] ?? null,
                'commentaire' => $validated['commentaire'] ?? null,
                'statut_publication' => EvaluationClient::PUBLICATION_EN_ATTENTE,
            ]);
        });

        return response()->json(['ok' => true, 'message' => 'Votre avis a été enregistré.'], 201);
    }
}

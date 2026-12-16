<?php

namespace App\Http\Controllers\Visiteur;

use App\Http\Controllers\Controller;
use App\Models\Annonce;
use App\Models\Categorie;
use App\Services\Carte;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * CU1 · BF-08 · RG24
 * Propriétaire : Lina
 */
class AnnonceController extends Controller
{
    public function __construct(private readonly Carte $carte)
    {
    }

    /** GET /annonces/{id} — Détail d'une annonce */
    public function afficher(string $id): View
    {
        $annonce = Annonce::from('V_ANNONCE_VISIBLE')
            ->where('id_annonce', $id)
            ->with(['photos', 'partenaire'])
            ->firstOrFail();

        return view('visiteur.annonce', [
            'titre'     => $annonce->titre,
            'annonce'   => $annonce,
            'photos'    => $annonce->photos,
            'categorie' => Categorie::find($annonce->id_categorie),
            'pointCarte' => $this->carte->points([$annonce])[0] ?? null,
        ]);
    }

    /** GET /api/annonces/{id}/disponibilites — Dates disponibles */
    public function disponibilites(Request $request, string $id): JsonResponse
    {
        $donnees = $request->validate([
            'date_debut' => 'nullable|date|required_with:date_fin',
            'date_fin'   => 'nullable|date|required_with:date_debut|after_or_equal:date_debut',
        ]);

        $annonce = Annonce::from('V_ANNONCE_VISIBLE')
            ->where('id_annonce', $id)
            ->firstOrFail();

        $debut = Carbon::parse($donnees['date_debut'] ?? $annonce->date_debut_dispo);
        $fin = Carbon::parse($donnees['date_fin'] ?? $annonce->date_fin_dispo);
        $debutAnnonce = Carbon::parse($annonce->date_debut_dispo);
        $finAnnonce = Carbon::parse($annonce->date_fin_dispo);

        if ($debut->lt($debutAnnonce) || $fin->gt($finAnnonce)) {
            return response()->json([
                'message' => 'La période demandée dépasse les dates de disponibilité.',
                'errors'  => [
                    'date_debut' => ['La période doit rester dans les dates de disponibilité de l’annonce.'],
                ],
            ], 422);
        }

        $periodesBloquees = DB::table('PERIODE_INDISPONIBLE')
            ->where('id_annonce', $annonce->id_annonce)
            ->where('date_debut', '<=', $fin->toDateString())
            ->where('date_fin', '>=', $debut->toDateString())
            ->select(['date_debut', 'date_fin', 'motif'])
            ->get()
            ->map(fn ($periode) => [
                'date_debut' => $periode->date_debut,
                'date_fin'   => $periode->date_fin,
                'motif'      => $periode->motif,
            ])
            ->all();

        $reservations = DB::table('RESERVATION')
            ->where('id_annonce', $annonce->id_annonce)
            ->whereIn('statut', ['En attente', 'Confirmee', 'En cours', 'Terminee'])
            ->where('date_debut', '<=', $fin->toDateString())
            ->where('date_fin', '>=', $debut->toDateString())
            ->select(['date_debut', 'date_fin'])
            ->get()
            ->map(fn ($reservation) => [
                'date_debut' => $reservation->date_debut,
                'date_fin'   => $reservation->date_fin,
                'motif'      => 'Réservation',
            ])
            ->all();

        $periodesIndisponibles = collect([...$periodesBloquees, ...$reservations])
            ->sortBy('date_debut')
            ->values()
            ->all();

        $datesDisponibles = [];
        foreach (CarbonPeriod::create($debut, $fin) as $date) {
            $jour = $date->toDateString();
            $indisponible = collect($periodesIndisponibles)->contains(
                fn ($periode) => $jour >= $periode['date_debut'] && $jour <= $periode['date_fin']
            );

            if (!$indisponible) {
                $datesDisponibles[] = $jour;
            }
        }

        // Dates au format AAAA-MM-JJ : avec le cast « date » d'Annonce, la valeur brute serait
        // un objet date converti en UTC (un jour de décalage) que reservation.js ne comprend pas.
        return response()->json([
            'ok'                     => true,
            'date_debut_dispo'       => Carbon::parse($annonce->date_debut_dispo)->toDateString(),
            'date_fin_dispo'         => Carbon::parse($annonce->date_fin_dispo)->toDateString(),
            'date_debut'             => $debut->toDateString(),
            'date_fin'               => $fin->toDateString(),
            'dates_disponibles'      => $datesDisponibles,
            'periodes_indisponibles' => $periodesIndisponibles,
        ]);
    }
}

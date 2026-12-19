<?php

namespace App\Http\Controllers\Partenaire;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\EvaluationPartenaire;
use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Gestion de la fiche client.
 * Propriétaire : Taha
 */
class FicheClientController extends Controller
{
    public function afficher(string $id): View
    {
        $partenaireId = Auth::guard('partenaire')->id();

        $client = Client::findOrFail($id);

        $reservations = Reservation::with(['annonce', 'evaluationPartenaire'])
            ->where('id_client', $client->id_client)
            ->whereHas('annonce', function ($query) use ($partenaireId) {
                $query->where('id_partenaire', $partenaireId);
            })
            ->orderByDesc('date_debut')
            ->get();

        // Un partenaire ne peut consulter que ses propres clients.
        abort_if($reservations->isEmpty(), 404);

        // RG22 : les coordonnées sont visibles uniquement
        // si au moins une réservation est confirmée, en cours ou terminée.
        $coordonneesVisibles = $reservations->contains(
            fn ($r) => in_array($r->statut, [
                Reservation::STATUT_CONFIRMEE,
                Reservation::STATUT_EN_COURS,
                Reservation::STATUT_TERMINEE,
            ])
        );

        // CU11 : récupérer la note moyenne du client et le nombre d'avis publiés.
        $noteClient = DB::table('V_NOTE_CLIENT')
            ->where('id_client', $client->id_client)
            ->first();

        $avisClient = EvaluationPartenaire::query()
            ->where('statut_publication', EvaluationPartenaire::PUBLICATION_PUBLIE)
            ->whereHas('reservation', fn ($query) => $query->where('id_client', $client->id_client))
            ->with('reservation.annonce')
            ->orderByDesc('date_publication')
            ->orderByDesc('date_evaluation')
            ->get();

        $nombreObjetsLoues = Reservation::where('id_client', $client->id_client)
            ->whereIn('statut', [
                Reservation::STATUT_CONFIRMEE,
                Reservation::STATUT_EN_COURS,
                Reservation::STATUT_TERMINEE,
            ])
            ->distinct()
            ->count('id_annonce');

        return view('partenaire.fiche-client', [
            'titre' => 'Fiche client',
            'client' => $client,
            'reservations' => $reservations,
            'coordonneesVisibles' => $coordonneesVisibles,
            'noteClient' => $noteClient,
            'avisClient' => $avisClient,
            'nombreObjetsLoues' => $nombreObjetsLoues,
        ]);
    }
}

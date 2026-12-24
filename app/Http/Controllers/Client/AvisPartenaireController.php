<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\EvaluationClient;
use App\Models\Partenaire;
use Illuminate\View\View;

class AvisPartenaireController extends Controller
{
    public function afficher(string $id): View
    {
        $partenaire = Partenaire::query()
            ->select(['id_partenaire', 'surnom', 'nom_complet'])
            ->findOrFail($id);

        $avisQuery = EvaluationClient::query()
            ->where('statut_publication', EvaluationClient::PUBLICATION_PUBLIE)
            ->whereHas('reservation.annonce', fn ($query) => $query->where('id_partenaire', $partenaire->id_partenaire));

        $resume = (clone $avisQuery)
            ->selectRaw('ROUND(AVG(note_partenaire), 2) AS note_moyenne, COUNT(*) AS nombre_avis')
            ->first();

        return view('client.avis-partenaire', [
            'partenaire' => $partenaire,
            'noteMoyenne' => $resume?->note_moyenne,
            'nombreAvis' => (int) ($resume?->nombre_avis ?? 0),
            'avis' => $avisQuery
                ->with('reservation.annonce')
                ->orderByDesc('date_publication')
                ->paginate(10),
        ]);
    }
}

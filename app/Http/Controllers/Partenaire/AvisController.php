<?php

namespace App\Http\Controllers\Partenaire;

use App\Http\Controllers\Controller;
use App\Models\EvaluationClient;
use Illuminate\View\View;

class AvisController extends Controller
{
    public function index(): View
    {
        $partenaireId = auth('partenaire')->id();

        return view('partenaire.avis', [
            'titre' => 'Avis reçus',
            'avis' => EvaluationClient::query()
                ->where('statut_publication', EvaluationClient::PUBLICATION_PUBLIE)
                ->whereHas('reservation.annonce', fn ($query) => $query->where('id_partenaire', $partenaireId))
                ->with('reservation.annonce')
                ->orderByDesc('date_publication')
                ->paginate(10),
        ]);
    }
}

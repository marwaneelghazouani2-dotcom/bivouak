<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * CU6 · BF-12 · RG19, RG20
 * Propriétaire : Lamiae
 */
class EvaluationController extends Controller
{
    /** GET /client/evaluations/{reservationId} — Évaluer la location */
    public function formulaire(string $reservationId): View
    {
        return view('client.evaluation', ['titre' => 'Évaluer la location']);
    }

    /** POST /api/client/evaluations — Enregistrer une évaluation */
    public function enregistrer(Request $request): JsonResponse
    {
        // TODO : valider, traiter, puis répondre en JSON
        return response()->json(['erreur' => 'Non implémenté : Enregistrer une évaluation (CU6)'], 501);
    }
}

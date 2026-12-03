<?php

namespace App\Http\Controllers\Partenaire;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * CU12 · BF-28 · RG19, RG20
 * Propriétaire : Lamiae
 */
class EvaluationClientController extends Controller
{
    /** POST /api/partenaire/evaluations — Évaluer un client */
    public function enregistrer(Request $request): JsonResponse
    {
        // TODO : valider, traiter, puis répondre en JSON
        return response()->json(['erreur' => 'Non implémenté : Évaluer un client (CU12)'], 501);
    }
}

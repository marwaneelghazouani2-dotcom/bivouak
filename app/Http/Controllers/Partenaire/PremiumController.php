<?php

namespace App\Http\Controllers\Partenaire;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * CU10 · BF-25 · RG8
 * Propriétaire : Taha
 */
class PremiumController extends Controller
{
    /** POST /api/partenaire/annonces/{id}/premium — Activer l'option premium */
    public function activer(Request $request, string $id): JsonResponse
    {
        // TODO : valider, traiter, puis répondre en JSON
        return response()->json(['erreur' => 'Non implémenté : Activer l\'option premium (CU10)'], 501);
    }
}

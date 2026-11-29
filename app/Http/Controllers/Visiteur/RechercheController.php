<?php

namespace App\Http\Controllers\Visiteur;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * CU1 · BF-05 à BF-07 · RG10, RG24
 * Propriétaire : Lina
 */
class RechercheController extends Controller
{
    /** GET /recherche — Recherche */
    public function index(): View
    {
        return view('visiteur.recherche', ['titre' => 'Recherche']);
    }

    /** GET /api/annonces — Résultats de recherche (liste et carte) */
    public function resultats(Request $request): JsonResponse
    {
        // TODO : valider, traiter, puis répondre en JSON
        return response()->json(['erreur' => 'Non implémenté : Résultats de recherche (liste et carte) (CU1)'], 501);
    }
}

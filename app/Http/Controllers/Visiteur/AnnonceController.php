<?php

namespace App\Http\Controllers\Visiteur;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * CU1 · BF-08 · RG24
 * Propriétaire : Lina
 */
class AnnonceController extends Controller
{
    /** GET /annonces/{id} — Détail d'une annonce */
    public function afficher(string $id): View
    {
        return view('visiteur.annonce', ['titre' => 'Détail d\'une annonce']);
    }

    /** GET /api/annonces/{id}/disponibilites — Dates disponibles */
    public function disponibilites(Request $request, string $id): JsonResponse
    {
        // TODO : valider, traiter, puis répondre en JSON
        return response()->json(['erreur' => 'Non implémenté : Dates disponibles (CU1)'], 501);
    }
}

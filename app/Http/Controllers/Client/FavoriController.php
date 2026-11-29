<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * BF-15
 * Propriétaire : Lina
 */
class FavoriController extends Controller
{
    /** GET /client/favoris — Mes favoris */
    public function index(): View
    {
        return view('client.favoris', ['titre' => 'Mes favoris']);
    }

    /** POST /api/client/favoris/{id} — Ajouter ou retirer un favori */
    public function basculer(Request $request, string $id): JsonResponse
    {
        // TODO : valider, traiter, puis répondre en JSON
        return response()->json(['erreur' => 'Non implémenté : Ajouter ou retirer un favori (BF-15)'], 501);
    }
}

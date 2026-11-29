<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * CU18 · BF-51
 * Propriétaire : Lamiae
 */
class CategorieController extends Controller
{
    /** GET /admin/categories — Catégories */
    public function index(): View
    {
        return view('admin.categories', ['titre' => 'Catégories']);
    }

    /** POST /api/admin/categories — Ajouter une catégorie */
    public function enregistrer(Request $request): JsonResponse
    {
        // TODO : valider, traiter, puis répondre en JSON
        return response()->json(['erreur' => 'Non implémenté : Ajouter une catégorie (CU18)'], 501);
    }

    /** POST /api/admin/categories/{id} — Modifier une catégorie */
    public function mettreAJour(Request $request, string $id): JsonResponse
    {
        // TODO : valider, traiter, puis répondre en JSON
        return response()->json(['erreur' => 'Non implémenté : Modifier une catégorie (CU18)'], 501);
    }

    /** POST /api/admin/categories/{id}/supprimer — Supprimer une catégorie */
    public function supprimer(Request $request, string $id): JsonResponse
    {
        // TODO : valider, traiter, puis répondre en JSON
        return response()->json(['erreur' => 'Non implémenté : Supprimer une catégorie (CU18)'], 501);
    }
}

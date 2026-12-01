<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

/**
 * CU18 · BF-51
 * Propriétaire : Lamiae
 */
class CategorieController extends Controller
{
    /** GET /admin/categories — Catégories */
    public function index(): View
    {
        return view('admin.categories', [
            'titre' => 'Catégories',
            'categories' => Categorie::query()->orderBy('libelle')->get(),
        ]);
    }

    /** POST /api/admin/categories — Ajouter une catégorie */
    public function enregistrer(Request $request): JsonResponse
    {
        $valide = $request->validate([
            'libelle' => ['required', 'string', 'max:100', 'unique:CATEGORIE,libelle'],
            'description' => ['nullable', 'string'],
        ]);

        $categorie = Categorie::create([
            'libelle' => trim($valide['libelle']),
            'description' => isset($valide['description']) ? trim($valide['description']) : null,
        ]);

        return response()->json([
            'ok' => true,
            'categorie' => $categorie,
            'message' => 'Catégorie ajoutée avec succès.',
        ], 201);
    }

    /** POST /api/admin/categories/{id} — Modifier une catégorie */
    public function mettreAJour(Request $request, string $id): JsonResponse
    {
        $categorie = Categorie::findOrFail($id);

        $valide = $request->validate([
            'libelle' => [
                'required',
                'string',
                'max:100',
                Rule::unique('CATEGORIE', 'libelle')->ignore($categorie->id_categorie, 'id_categorie'),
            ],
            'description' => ['nullable', 'string'],
        ]);

        $categorie->update([
            'libelle' => trim($valide['libelle']),
            'description' => isset($valide['description']) ? trim($valide['description']) : null,
        ]);

        return response()->json([
            'ok' => true,
            'categorie' => $categorie,
            'message' => 'Catégorie modifiée avec succès.',
        ]);
    }

    /** POST /api/admin/categories/{id}/supprimer — Supprimer une catégorie */
    public function supprimer(Request $request, string $id): JsonResponse
    {
        $categorie = Categorie::findOrFail($id);

        try {
            $categorie->delete();
        } catch (\Illuminate\Database\QueryException) {
            return response()->json([
                'ok' => false,
                'message' => 'Cette catégorie est utilisée par une annonce et ne peut pas être supprimée.',
            ], 422);
        }

        return response()->json([
            'ok' => true,
            'message' => 'Catégorie supprimée avec succès.',
        ]);
    }
}

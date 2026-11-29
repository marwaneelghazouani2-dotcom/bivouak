<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * CU19 · BF-52 · RG3
 * Propriétaire : Lamiae
 */
class UtilisateurController extends Controller
{
    /** GET /admin/utilisateurs — Utilisateurs */
    public function index(): View
    {
        return view('admin.utilisateurs', ['titre' => 'Utilisateurs']);
    }

    /** POST /api/admin/utilisateurs/{type}/{id}/bloquer — Bloquer un compte */
    public function bloquer(Request $request, string $type, string $id): JsonResponse
    {
        // TODO : valider, traiter, puis répondre en JSON
        return response()->json(['erreur' => 'Non implémenté : Bloquer un compte (CU19)'], 501);
    }

    /** POST /api/admin/utilisateurs/{type}/{id}/reactiver — Réactiver un compte */
    public function reactiver(Request $request, string $type, string $id): JsonResponse
    {
        // TODO : valider, traiter, puis répondre en JSON
        return response()->json(['erreur' => 'Non implémenté : Réactiver un compte (CU19)'], 501);
    }
}

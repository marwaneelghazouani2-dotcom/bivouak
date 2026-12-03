<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * CU20 · BF-53 · RG7
 * Propriétaire : Lamiae
 */
class ModerationController extends Controller
{
    /** GET /admin/moderation — Modération */
    public function index(): View
    {
        return view('admin.moderation', ['titre' => 'Modération']);
    }

    /** POST /api/admin/annonces/{id}/supprimer — Supprimer une annonce */
    public function supprimerAnnonce(Request $request, string $id): JsonResponse
    {
        // TODO : valider, traiter, puis répondre en JSON
        return response()->json(['erreur' => 'Non implémenté : Supprimer une annonce (CU20)'], 501);
    }

    /** POST /api/admin/avis/{type}/{id}/masquer — Masquer un avis */
    public function masquerAvis(Request $request, string $type, string $id): JsonResponse
    {
        // TODO : valider, traiter, puis répondre en JSON
        return response()->json(['erreur' => 'Non implémenté : Masquer un avis (CU20)'], 501);
    }
}

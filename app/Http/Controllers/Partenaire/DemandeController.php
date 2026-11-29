<?php

namespace App\Http\Controllers\Partenaire;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * CU13 · BF-29 · RG14
 * Propriétaire : Taha
 */
class DemandeController extends Controller
{
    /** GET /partenaire/demandes — Demandes de réservation */
    public function index(): View
    {
        return view('partenaire.demandes', ['titre' => 'Demandes de réservation']);
    }

    /** POST /api/partenaire/demandes/{id}/accepter — Accepter */
    public function accepter(Request $request, string $id): JsonResponse
    {
        // TODO : valider, traiter, puis répondre en JSON
        return response()->json(['erreur' => 'Non implémenté : Accepter (CU13)'], 501);
    }

    /** POST /api/partenaire/demandes/{id}/refuser — Refuser */
    public function refuser(Request $request, string $id): JsonResponse
    {
        // TODO : valider, traiter, puis répondre en JSON
        return response()->json(['erreur' => 'Non implémenté : Refuser (CU13)'], 501);
    }
}

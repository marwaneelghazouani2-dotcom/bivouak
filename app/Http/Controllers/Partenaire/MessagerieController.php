<?php

namespace App\Http\Controllers\Partenaire;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * CU5 · BF-11, BF-40 · RG15
 * Propriétaire : Marouane
 */
class MessagerieController extends Controller
{
    /** GET /partenaire/messages — Messages */
    public function index(): View
    {
        return view('partenaire.messagerie', ['titre' => 'Messages']);
    }

    /** GET /api/partenaire/conversations/{id}/messages — Messages d'une conversation */
    public function messages(Request $request, string $id): JsonResponse
    {
        // TODO : valider, traiter, puis répondre en JSON
        return response()->json(['erreur' => 'Non implémenté : Messages d\'une conversation (CU5)'], 501);
    }

    /** POST /api/partenaire/conversations/{id}/messages — Envoyer un message */
    public function envoyer(Request $request, string $id): JsonResponse
    {
        // TODO : valider, traiter, puis répondre en JSON
        return response()->json(['erreur' => 'Non implémenté : Envoyer un message (CU5)'], 501);
    }
}

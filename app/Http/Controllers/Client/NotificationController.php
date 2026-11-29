<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * CU7 · BF-13 · RG23
 * Propriétaire : Marouane
 */
class NotificationController extends Controller
{
    /** GET /client/notifications — Mes notifications */
    public function index(): View
    {
        return view('client.notifications', ['titre' => 'Mes notifications']);
    }

    /** POST /api/client/notifications — Activer ou couper les notifications */
    public function mettreAJour(Request $request): JsonResponse
    {
        // TODO : valider, traiter, puis répondre en JSON
        return response()->json(['erreur' => 'Non implémenté : Activer ou couper les notifications (CU7)'], 501);
    }
}

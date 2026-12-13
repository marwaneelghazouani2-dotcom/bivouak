<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * CU7 · BF-13 · RG23 — le client règle ses notifications et voit celles qu'il a reçues.
 * Propriétaire : Marouane
 */
class NotificationController extends Controller
{
    /** GET /client/notifications — Mes notifications */
    public function index(): View
    {
        $client = Client::findOrFail(auth('client')->id());

        // Les 50 dernières notifications du client, avec leur annonce (une seule requête de plus)
        $notifications = Notification::where('id_client', $client->id_client)
            ->with('annonce')
            ->orderByDesc('date_envoi')
            ->limit(50)
            ->get();

        // Ouvrir la page = les notifications sont lues (la liste ci-dessus garde l'ancien état pour le badge « Nouveau »)
        Notification::where('id_client', $client->id_client)
            ->where('lue', false)
            ->update(['lue' => true]);

        return view('client.notifications', [
            'titre' => 'Mes notifications',
            'actives' => (bool) $client->notifications_actives,
            'notifications' => $notifications,
        ]);
    }

    /** POST /api/client/notifications — Activer ou couper les notifications (RG23 : à tout moment) */
    public function mettreAJour(Request $request): JsonResponse
    {
        // Validation : en cas d'erreur, Laravel répond automatiquement 422
        $donnees = $request->validate(['actives' => ['required', 'boolean']]);
        $actives = (bool) $donnees['actives'];

        Client::where('id_client', auth('client')->id())
            ->update(['notifications_actives' => $actives]);

        return response()->json([
            'ok' => true,
            'actives' => $actives,
            'message' => $actives
                ? 'Notifications activées : vous serez prévenu des nouvelles annonces.'
                : 'Notifications coupées : vous ne recevrez plus de notification.',
        ]);
    }
}
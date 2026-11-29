<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * CU4 · BF-09, BF-10, BF-14 · RG9 à RG14
 * Propriétaire : Ilyass
 */
class ReservationController extends Controller
{
    /** GET /client/reservations — Mes réservations */
    public function index(): View
    {
        return view('client.reservations', ['titre' => 'Mes réservations']);
    }

    /** POST /api/client/reservations/montant — Calcul du montant (RG11) */
    public function calculerMontant(Request $request): JsonResponse
    {
        // TODO : valider, traiter, puis répondre en JSON
        return response()->json(['erreur' => 'Non implémenté : Calcul du montant (RG11) (CU4)'], 501);
    }

    /** POST /api/client/reservations — Demande de réservation */
    public function enregistrer(Request $request): JsonResponse
    {
        // TODO : valider, traiter, puis répondre en JSON
        return response()->json(['erreur' => 'Non implémenté : Demande de réservation (CU4)'], 501);
    }

    /** POST /api/client/reservations/{id}/annuler — Annuler une réservation */
    public function annuler(Request $request, string $id): JsonResponse
    {
        // TODO : valider, traiter, puis répondre en JSON
        return response()->json(['erreur' => 'Non implémenté : Annuler une réservation (CU4)'], 501);
    }
}

<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\EvaluationClient;
use App\Models\Reservation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * CU6 · BF-12 · RG19, RG20
 * Propriétaire : Lamiae
 */
class EvaluationController extends Controller
{
    /** GET /client/evaluations/{reservationId} — Évaluer la location */
    public function formulaire(Request $request, string $reservationId): View|JsonResponse
    {
        $reservation = Reservation::query()->findOrFail($reservationId);

        if ((int) $reservation->id_client !== (int) $request->user('client')->id_client) {
            abort(403, 'Cette réservation ne vous appartient pas.');
        }

        if ($reservation->statut !== Reservation::STATUT_TERMINEE) {
            abort(422, 'Évaluation possible uniquement après une location terminée.');
        }

        if (EvaluationClient::query()->where('id_reservation', $reservationId)->exists()) {
            abort(409, 'Vous avez déjà évalué cette location.');
        }

        return view('client.evaluation', [
            'titre' => 'Évaluer la location',
            'reservation' => $reservation,
        ]);
    }

    /** POST /api/client/evaluations — Enregistrer une évaluation */
    public function enregistrer(Request $request): JsonResponse
    {
        $valide = $request->validate([
            'id_reservation' => ['required', 'integer'],
            'note_objet' => ['required', 'integer', 'between:1,5'],
            'note_partenaire' => ['required', 'integer', 'between:1,5'],
            'commentaire' => ['nullable', 'string', 'max:2000'],
        ]);

        $reservation = Reservation::query()->findOrFail($valide['id_reservation']);

        if ((int) $reservation->id_client !== (int) $request->user('client')->id_client) {
            return response()->json(['message' => 'Cette réservation ne vous appartient pas.'], 403);
        }

        if ($reservation->statut !== Reservation::STATUT_TERMINEE) {
            return response()->json(['message' => 'La réservation doit être terminée.'], 422);
        }

        if (EvaluationClient::query()->where('id_reservation', $reservation->id_reservation)->exists()) {
            return response()->json(['message' => 'Cette évaluation existe déjà.'], 409);
        }

        $evaluation = EvaluationClient::create([
            'id_reservation' => $reservation->id_reservation,
            'note_objet' => $valide['note_objet'],
            'note_partenaire' => $valide['note_partenaire'],
            'commentaire' => isset($valide['commentaire']) ? trim($valide['commentaire']) : null,
            'statut_publication' => EvaluationClient::PUBLICATION_EN_ATTENTE,
        ]);

        return response()->json(['ok' => true, 'evaluation' => $evaluation], 201);
    }
}

<?php

namespace App\Http\Controllers\Partenaire;

use App\Http\Controllers\Controller;
use App\Models\Annonce;
use App\Models\EvaluationPartenaire;
use App\Models\Reservation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * CU12 · BF-28 · RG19, RG20
 * Propriétaire : Lamiae
 */
class EvaluationClientController extends Controller
{
    /** POST /api/partenaire/evaluations — Évaluer un client */
    public function enregistrer(Request $request): JsonResponse
    {
        $valide = $request->validate([
            'id_reservation' => ['required', 'integer'],
            'note_client' => ['required', 'integer', 'between:1,5'],
            'commentaire' => ['nullable', 'string', 'max:2000'],
        ]);

        $reservation = Reservation::query()->findOrFail($valide['id_reservation']);
        $annonce = Annonce::query()->findOrFail($reservation->id_annonce);

        if ((int) $annonce->id_partenaire !== (int) $request->user('partenaire')->id_partenaire) {
            return response()->json(['message' => 'Cette réservation ne vous appartient pas.'], 403);
        }

        if ($reservation->statut !== Reservation::STATUT_TERMINEE) {
            return response()->json(['message' => 'La réservation doit être terminée.'], 422);
        }

        if (EvaluationPartenaire::query()->where('id_reservation', $reservation->id_reservation)->exists()) {
            return response()->json(['message' => 'Cette évaluation existe déjà.'], 409);
        }

        $evaluation = EvaluationPartenaire::create([
            'id_reservation' => $reservation->id_reservation,
            'note_client' => $valide['note_client'],
            'commentaire' => isset($valide['commentaire']) ? trim($valide['commentaire']) : null,
            'statut_publication' => EvaluationPartenaire::PUBLICATION_EN_ATTENTE,
        ]);

        return response()->json(['ok' => true, 'evaluation' => $evaluation], 201);
    }
}

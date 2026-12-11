<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\EvaluationClient;
use App\Models\Reservation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * CU6 · BF-12 · RG19, RG20
 * Propriétaire : Lamiae
 */
class EvaluationController extends Controller
{
    /** GET /client/evaluations/{reservationId} — Évaluer la location */
    public function formulaire(string $reservationId): View
    {
        $reservation = Reservation::query()
            ->with('annonce.partenaire')
            ->where('id_client', auth('client')->id())
            ->findOrFail($reservationId);

        abort_unless($reservation->statut === Reservation::STATUT_TERMINEE, 403, 'La réservation doit être terminée pour être évaluée.');
        abort_if(
            EvaluationClient::query()->where('id_reservation', $reservation->id_reservation)->exists(),
            409,
            'Cette réservation a déjà été évaluée.'
        );

        return view('client.evaluation', [
            'titre' => 'Évaluer la location',
            'reservation' => $reservation,
        ]);
    }

    /** POST /api/client/evaluations — Enregistrer une évaluation */
    public function enregistrer(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_reservation' => ['required', 'integer', 'min:1'],
            'note_objet' => ['required', 'integer', 'between:1,5'],
            'note_partenaire' => ['required', 'integer', 'between:1,5'],
            'commentaire' => ['nullable', 'string', 'max:5000'],
        ]);

        DB::transaction(function () use ($validated): void {
            $reservation = Reservation::query()
                ->where('id_client', auth('client')->id())
                ->lockForUpdate()
                ->findOrFail($validated['id_reservation']);

            abort_unless($reservation->statut === Reservation::STATUT_TERMINEE, 403, 'La réservation doit être terminée pour être évaluée.');

            if (EvaluationClient::query()->where('id_reservation', $reservation->id_reservation)->exists()) {
                throw ValidationException::withMessages([
                    'id_reservation' => 'Cette réservation a déjà été évaluée.',
                ]);
            }

            EvaluationClient::query()->create([
                'id_reservation' => $reservation->id_reservation,
                'note_objet' => $validated['note_objet'],
                'note_partenaire' => $validated['note_partenaire'],
                'commentaire' => $validated['commentaire'] ?? null,
                'statut_publication' => EvaluationClient::PUBLICATION_EN_ATTENTE,
            ]);
        });

        return response()->json(['ok' => true, 'message' => 'Votre avis a été enregistré.'], 201);
    }
}

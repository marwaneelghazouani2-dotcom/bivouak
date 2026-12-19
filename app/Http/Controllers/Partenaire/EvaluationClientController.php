<?php

namespace App\Http\Controllers\Partenaire;

use App\Http\Controllers\Controller;
use App\Models\EvaluationPartenaire;
use App\Models\Reservation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * CU12 · BF-28 · RG19, RG20
 * Propriétaire : Lamiae
 */
class EvaluationClientController extends Controller
{
    /** GET /partenaire/evaluations — Évaluations de clients à donner */
    public function index(): View
    {
        return view('partenaire.evaluations', [
            'titre' => 'Évaluations des clients',
            'reservations' => Reservation::query()
                ->where('statut', Reservation::STATUT_TERMINEE)
                ->whereHas('annonce', fn ($query) => $query->where('id_partenaire', auth('partenaire')->id()))
                ->whereDoesntHave('evaluationPartenaire')
                ->with(['client', 'annonce'])
                ->orderByDesc('date_fin')
                ->get(),
        ]);
    }

    /** POST /api/partenaire/evaluations — Évaluer un client */
    public function enregistrer(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_reservation' => ['required', 'integer', 'min:1'],
            'note_client' => ['required', 'integer', 'between:1,5'],
            'criteres_client' => ['nullable', 'array'],
            'criteres_client.*' => ['nullable', 'integer', 'between:1,5'],
            'commentaire' => ['nullable', 'string', 'max:5000'],
        ]);

        DB::transaction(function () use ($validated): void {
            $reservation = Reservation::query()
                ->where('statut', Reservation::STATUT_TERMINEE)
                ->whereHas('annonce', fn ($query) => $query->where('id_partenaire', auth('partenaire')->id()))
                ->lockForUpdate()
                ->findOrFail($validated['id_reservation']);

            if (EvaluationPartenaire::query()->where('id_reservation', $reservation->id_reservation)->exists()) {
                throw ValidationException::withMessages([
                    'id_reservation' => 'Cette réservation a déjà été évaluée.',
                ]);
            }

            EvaluationPartenaire::query()->create([
                'id_reservation' => $reservation->id_reservation,
                'note_client' => $validated['note_client'],
                'criteres_client' => $validated['criteres_client'] ?? null,
                'commentaire' => $validated['commentaire'] ?? null,
                'statut_publication' => EvaluationPartenaire::PUBLICATION_EN_ATTENTE,
            ]);
        });

        return response()->json(['ok' => true, 'message' => 'Votre évaluation du client a été enregistrée.'], 201);
    }
}

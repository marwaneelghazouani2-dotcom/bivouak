<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActionModeration;
use App\Models\Annonce;
use App\Models\EvaluationClient;
use App\Models\EvaluationPartenaire;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
        return view('admin.moderation', [
            'titre' => 'Modération',
            'annonces' => Annonce::query()
                ->where('statut', '!=', Annonce::STATUT_SUPPRIMEE)
                ->with('partenaire')
                ->orderByDesc('date_creation')
                ->get(),
            'evaluationsClient' => EvaluationClient::query()
                ->where('statut_publication', '!=', EvaluationClient::PUBLICATION_MASQUE)
                ->with('reservation.annonce', 'reservation.client')
                ->orderByDesc('date_evaluation')
                ->get(),
            'evaluationsPartenaire' => EvaluationPartenaire::query()
                ->where('statut_publication', '!=', EvaluationPartenaire::PUBLICATION_MASQUE)
                ->with('reservation.annonce', 'reservation.client')
                ->orderByDesc('date_evaluation')
                ->get(),
        ]);
    }

    /** POST /api/admin/annonces/{id}/supprimer — Supprimer une annonce */
    public function supprimerAnnonce(Request $request, string $id): JsonResponse
    {
        $validated = $request->validate([
            'motif' => ['nullable', 'string', 'max:5000'],
        ]);

        validator(['id' => $id], ['id' => ['required', 'integer', 'min:1']])->validate();

        DB::transaction(function () use ($id, $validated): void {
            $annonce = Annonce::query()->findOrFail((int) $id);
            $annonce->statut = Annonce::STATUT_SUPPRIMEE;
            $annonce->save();

            ActionModeration::query()->create([
                'id_admin' => auth('admin')->id(),
                'type_action' => 'supprimer_annonce',
                'cible_type' => 'annonce',
                'cible_id' => (int) $id,
                'motif' => $validated['motif'] ?? null,
            ]);
        });

        return response()->json(['ok' => true, 'message' => 'L’annonce a été supprimée.']);
    }

    /** POST /api/admin/avis/{type}/{id}/masquer — Masquer un avis */
    public function masquerAvis(Request $request, string $type, string $id): JsonResponse
    {
        $validated = $request->validate([
            'motif' => ['nullable', 'string', 'max:5000'],
        ]);

        validator(
            ['type' => $type, 'id' => $id],
            ['type' => ['required', 'in:evaluation_client,evaluation_partenaire'], 'id' => ['required', 'integer', 'min:1']]
        )->validate();

        $modele = $type === 'evaluation_client' ? EvaluationClient::class : EvaluationPartenaire::class;

        DB::transaction(function () use ($modele, $type, $id, $validated): void {
            $evaluation = $modele::query()->findOrFail((int) $id);
            $evaluation->statut_publication = EvaluationClient::PUBLICATION_MASQUE;
            $evaluation->save();

            ActionModeration::query()->create([
                'id_admin' => auth('admin')->id(),
                'type_action' => 'masquer_avis',
                'cible_type' => $type,
                'cible_id' => (int) $id,
                'motif' => $validated['motif'] ?? null,
            ]);
        });

        return response()->json(['ok' => true, 'message' => 'L’avis a été masqué.']);
    }
}

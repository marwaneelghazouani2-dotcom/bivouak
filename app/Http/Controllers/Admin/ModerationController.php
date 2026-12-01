<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActionModeration;
use App\Models\Annonce;
use App\Models\EvaluationClient;
use App\Models\EvaluationPartenaire;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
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
            'annonces' => Annonce::query()->where('statut', 'Active')->orderByDesc('date_creation')->get(),
            'avisClients' => EvaluationClient::query()->where('statut_publication', '!=', 'Masque')->get(),
            'avisPartenaires' => EvaluationPartenaire::query()->where('statut_publication', '!=', 'Masque')->get(),
        ]);
    }

    /** POST /api/admin/annonces/{id}/supprimer — Supprimer une annonce */
    public function supprimerAnnonce(Request $request, string $id): JsonResponse
    {
        $motif = trim((string) $request->validate(['motif' => ['nullable', 'string', 'max:255']])['motif'] ?? '');
        $annonce = Annonce::query()->findOrFail($id);
        $annonce->statut = 'Supprimee';
        $annonce->save();

        ActionModeration::create([
            'id_admin' => $request->user('admin')->id_admin,
            'type_action' => 'Supprimer annonce',
            'cible_type' => 'annonce',
            'cible_id' => (int) $annonce->id_annonce,
            'motif' => $motif ?: null,
        ]);

        return response()->json(['ok' => true, 'message' => 'Annonce supprimée.']);
    }

    /** POST /api/admin/avis/{type}/{id}/masquer — Masquer un avis */
    public function masquerAvis(Request $request, string $type, string $id): JsonResponse
    {
        $motif = trim((string) $request->validate(['motif' => ['nullable', 'string', 'max:255']])['motif'] ?? '');

        if (strtolower($type) === 'client') {
            $avis = EvaluationClient::query()->findOrFail($id);
            $cibleType = 'evaluation_client';
        } elseif (strtolower($type) === 'partenaire') {
            $avis = EvaluationPartenaire::query()->findOrFail($id);
            $cibleType = 'evaluation_partenaire';
        } else {
            return response()->json(['message' => 'Type d’avis invalide.'], 422);
        }

        $avis->statut_publication = 'Masque';
        $avis->save();

        ActionModeration::create([
            'id_admin' => $request->user('admin')->id_admin,
            'type_action' => 'Masquer avis',
            'cible_type' => $cibleType,
            'cible_id' => (int) $avis->getKey(),
            'motif' => $motif ?: null,
        ]);

        return response()->json(['ok' => true, 'message' => 'Avis masqué.']);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActionModeration;
use App\Models\Annonce;
use App\Models\Categorie;
use App\Models\EvaluationClient;
use App\Models\EvaluationPartenaire;
use App\Models\SignalementAnnonce;
use App\Models\SignalementAvis;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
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
            'signalementsAvis' => SignalementAvis::query()
                ->with([
                    'evaluationClient.reservation.annonce',
                    'evaluationClient.reservation.client',
                    'evaluationPartenaire.reservation.annonce',
                    'evaluationPartenaire.reservation.client',
                    'client',
                    'partenaire',
                ])
                ->orderByDesc('date_signalement')
                ->get(),
            'signalementsAnnonces' => SignalementAnnonce::query()
                ->with(['annonce.partenaire', 'client', 'partenaire'])
                ->orderByDesc('date_signalement')
                ->get(),
        ]);
    }

    public function modifierAnnonce(string $id): View
    {
        $annonce = Annonce::query()->findOrFail((int) $id);
        abort_if($annonce->statut === Annonce::STATUT_SUPPRIMEE, 404);

        return view('admin.modifier-annonce', [
            'titre' => 'Modifier une annonce',
            'annonce' => $annonce,
            'categories' => Categorie::query()->orderBy('libelle')->get(),
        ]);
    }

    public function mettreAJourAnnonce(Request $request, string $id): RedirectResponse
    {
        $annonce = Annonce::query()->findOrFail((int) $id);
        abort_if($annonce->statut === Annonce::STATUT_SUPPRIMEE, 404);

        $donnees = $request->validate([
            'titre' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string'],
            'prix_jour' => ['required', 'numeric', 'gt:0'],
            'ville' => ['required', 'string', 'max:100'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'date_debut_dispo' => ['required', 'date'],
            'date_fin_dispo' => ['required', 'date', 'after_or_equal:date_debut_dispo'],
            'id_categorie' => ['required', 'exists:CATEGORIE,id_categorie'],
            'livraison_possible' => ['nullable', 'boolean'],
            'zone_livraison' => ['required_if:livraison_possible,1', 'nullable', 'string', 'max:255'],
            'tarif_livraison' => ['required_if:livraison_possible,1', 'nullable', 'numeric', 'min:0'],
        ]);

        $donnees['livraison_possible'] = $request->boolean('livraison_possible');
        if (! $donnees['livraison_possible']) {
            $donnees['zone_livraison'] = null;
            $donnees['tarif_livraison'] = null;
        }

        DB::transaction(function () use ($annonce, $donnees): void {
            $annonce->fill($donnees)->save();

            ActionModeration::query()->create([
                'id_admin' => auth('admin')->id(),
                'type_action' => 'modifier_annonce',
                'cible_type' => 'annonce',
                'cible_id' => $annonce->id_annonce,
                'motif' => 'Modification administrative',
            ]);
        });

        return redirect()
            ->route('admin.moderation')
            ->with('succes', 'L’annonce a été modifiée.');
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

            SignalementAnnonce::query()
                ->where('id_annonce', (int) $id)
                ->update(['statut' => SignalementAnnonce::STATUT_TRAITE]);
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

            SignalementAvis::query()
                ->where($type === 'evaluation_client' ? 'id_eval_client' : 'id_eval_partenaire', (int) $id)
                ->update(['statut' => SignalementAvis::STATUT_TRAITE]);
        });

        return response()->json(['ok' => true, 'message' => 'L’avis a été masqué.']);
    }

    public function mettreAJourSignalement(Request $request, string $id): JsonResponse
    {
        $validated = $request->validate([
            'statut' => ['required', 'in:Nouvelle,En cours,Traitee'],
        ]);
        validator(['id' => $id], ['id' => ['required', 'integer', 'min:1']])->validate();

        $signalement = SignalementAvis::query()->findOrFail((int) $id);
        $signalement->statut = $validated['statut'];
        $signalement->save();

        return response()->json([
            'ok' => true,
            'message' => 'Le statut du signalement a été mis à jour.',
        ]);
    }

    public function mettreAJourSignalementAnnonce(Request $request, string $id): JsonResponse
    {
        $validated = $request->validate([
            'statut' => ['required', 'in:Nouvelle,En cours,Traitee'],
        ]);
        validator(['id' => $id], ['id' => ['required', 'integer', 'min:1']])->validate();

        $signalement = SignalementAnnonce::query()->findOrFail((int) $id);
        $signalement->statut = $validated['statut'];
        $signalement->save();

        return response()->json([
            'ok' => true,
            'message' => 'Le statut du signalement a été mis à jour.',
        ]);
    }
}

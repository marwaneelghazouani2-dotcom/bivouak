<?php

namespace App\Http\Controllers;

use App\Models\EvaluationClient;
use App\Models\EvaluationPartenaire;
use App\Models\SignalementAvis;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AvisSignalementController extends Controller
{
    public function signalerAvisClient(Request $request, string $id): RedirectResponse
    {
        $donnees = $this->valider($request);
        $clientId = (int) auth('client')->id();
        $evaluation = EvaluationClient::query()
            ->where('statut_publication', EvaluationClient::PUBLICATION_PUBLIE)
            ->with('reservation')
            ->findOrFail((int) $id);

        abort_if((int) $evaluation->reservation?->id_client === $clientId, 403);

        $signalement = SignalementAvis::query()->firstOrCreate(
            ['id_eval_client' => $evaluation->id_eval_client, 'id_client' => $clientId],
            [
                'motif' => $donnees['motif'],
                'description' => $donnees['description'] ?? null,
            ]
        );

        return $this->confirmer($signalement);
    }

    public function signalerAvisPartenaire(Request $request, string $id): RedirectResponse
    {
        $donnees = $this->valider($request);
        $clientId = (int) auth('client')->id();
        $evaluation = EvaluationPartenaire::query()
            ->where('statut_publication', EvaluationPartenaire::PUBLICATION_PUBLIE)
            ->whereHas('reservation', fn ($query) => $query->where('id_client', $clientId))
            ->findOrFail((int) $id);

        $signalement = SignalementAvis::query()->firstOrCreate(
            ['id_eval_partenaire' => $evaluation->id_eval_partenaire, 'id_client' => $clientId],
            [
                'motif' => $donnees['motif'],
                'description' => $donnees['description'] ?? null,
            ]
        );

        return $this->confirmer($signalement);
    }

    public function signalerAvisPartenaireParPartenaire(Request $request, string $id): RedirectResponse
    {
        $donnees = $this->valider($request);
        $partenaireId = (int) auth('partenaire')->id();
        $evaluation = EvaluationClient::query()
            ->where('statut_publication', EvaluationClient::PUBLICATION_PUBLIE)
            ->whereHas('reservation.annonce', fn ($query) => $query->where('id_partenaire', $partenaireId))
            ->findOrFail((int) $id);

        $signalement = SignalementAvis::query()->firstOrCreate(
            ['id_eval_client' => $evaluation->id_eval_client, 'id_partenaire' => $partenaireId],
            [
                'motif' => $donnees['motif'],
                'description' => $donnees['description'] ?? null,
            ]
        );

        return $this->confirmer($signalement);
    }

    private function valider(Request $request): array
    {
        return $request->validate([
            'motif' => ['required', 'string', 'in:'.implode(',', SignalementAvis::MOTIFS)],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);
    }

    private function confirmer(SignalementAvis $signalement): RedirectResponse
    {
        if (! $signalement->wasRecentlyCreated) {
            throw ValidationException::withMessages([
                'avis' => 'Vous avez déjà signalé cet avis.',
            ]);
        }

        return back()->with('succes', 'Votre signalement a été transmis à la modération.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Annonce;
use App\Models\SignalementAnnonce;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AnnonceSignalementController extends Controller
{
    public function signalerParClient(Request $request, string $id): RedirectResponse
    {
        $donnees = $this->valider($request);
        $annonce = Annonce::query()
            ->from('V_ANNONCE_VISIBLE as ANNONCE')
            ->findOrFail((int) $id);
        $clientId = (int) auth('client')->id();

        $signalement = SignalementAnnonce::query()->firstOrCreate(
            ['id_annonce' => $annonce->id_annonce, 'id_client' => $clientId],
            [
                'motif' => $donnees['motif'],
                'description' => $donnees['description'] ?? null,
            ]
        );

        return $this->confirmer($signalement);
    }

    public function signalerParPartenaire(Request $request, string $id): RedirectResponse
    {
        $donnees = $this->valider($request);
        $partenaireId = (int) auth('partenaire')->id();
        $annonce = Annonce::query()
            ->from('V_ANNONCE_VISIBLE as ANNONCE')
            ->findOrFail((int) $id);

        abort_if((int) $annonce->id_partenaire === $partenaireId, 403);

        $signalement = SignalementAnnonce::query()->firstOrCreate(
            ['id_annonce' => $annonce->id_annonce, 'id_partenaire' => $partenaireId],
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
            'motif' => ['required', 'string', 'in:'.implode(',', SignalementAnnonce::MOTIFS)],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);
    }

    private function confirmer(SignalementAnnonce $signalement): RedirectResponse
    {
        if (! $signalement->wasRecentlyCreated) {
            throw ValidationException::withMessages([
                'annonce' => 'Vous avez déjà signalé cette annonce.',
            ]);
        }

        return back()->with('succes', 'Votre signalement a été transmis à la modération.');
    }
}

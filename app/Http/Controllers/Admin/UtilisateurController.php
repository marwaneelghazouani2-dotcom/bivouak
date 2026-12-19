<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActionModeration;
use App\Models\Client;
use App\Models\Partenaire;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * CU19 · BF-52 · RG3
 * Propriétaire : Lamiae
 */
class UtilisateurController extends Controller
{
    /** GET /admin/utilisateurs — Utilisateurs */
    public function index(): View
    {
        $clients = Client::query()->get([
            'id_client',
            'surnom',
            'email',
            'statut_compte',
            'date_inscription',
        ])->map(fn (Client $client): array => [
            'id' => $client->id_client,
            'type' => 'client',
            'surnom' => $client->surnom,
            'email' => $client->email,
            'statut_compte' => $client->statut_compte,
            'date_inscription' => $client->date_inscription,
        ]);

        $partenaires = Partenaire::query()->get([
            'id_partenaire',
            'surnom',
            'email',
            'statut_compte',
            'date_inscription',
        ])->map(fn (Partenaire $partenaire): array => [
            'id' => $partenaire->id_partenaire,
            'type' => 'partenaire',
            'surnom' => $partenaire->surnom,
            'email' => $partenaire->email,
            'statut_compte' => $partenaire->statut_compte,
            'date_inscription' => $partenaire->date_inscription,
        ]);

        return view('admin.utilisateurs', [
            'titre' => 'Utilisateurs',
            'utilisateurs' => $clients->concat($partenaires) //Permet de regrouper les deux collections.
                ->sortByDesc('date_inscription')
                ->values(),
        ]);
    }

    /** POST /api/admin/utilisateurs/{type}/{id}/bloquer — Bloquer un compte */
    public function bloquer(Request $request, string $type, string $id): JsonResponse
    {
        $validated = $request->validate([
            'motif' => ['nullable', 'string', 'max:5000'],
        ]);

        return $this->changerStatut($type, $id, 'bloque', 'bloquer', $validated['motif'] ?? null);
    }

    /** POST /api/admin/utilisateurs/{type}/{id}/reactiver — Réactiver un compte */
    public function reactiver(Request $request, string $type, string $id): JsonResponse
    {
        $validated = $request->validate([
            'motif' => ['nullable', 'string', 'max:5000'],
        ]);

        return $this->changerStatut($type, $id, 'actif', 'reactiver', $validated['motif'] ?? null);
    }

    private function changerStatut(string $type, string $id, string $statut, string $action, ?string $motif): JsonResponse
    {
        validator(
            ['type' => $type, 'id' => $id],
            ['type' => ['required', 'in:client,partenaire'], 'id' => ['required', 'integer', 'min:1']]
        )->validate();

        $modele = $type === 'client' ? Client::class : Partenaire::class;

        DB::transaction(function () use ($modele, $id, $statut, $action, $motif, $type): void {
            $compte = $modele::query()->findOrFail((int) $id);
            $compte->statut_compte = $statut;
            $compte->save();

            ActionModeration::query()->create([
                'id_admin' => auth('admin')->id(),
                'type_action' => $action,
                'cible_type' => $type,
                'cible_id' => (int) $id,
                'motif' => $motif,
            ]);
        });

        return response()->json([
            'ok' => true,
            'message' => $action === 'bloquer' ? 'Le compte a été bloqué.' : 'Le compte a été réactivé.',
        ]);
    }
}

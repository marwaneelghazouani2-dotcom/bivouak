<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Partenaire;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

/**
 * CU19 · BF-52 · RG3
 * Propriétaire : Lamiae
 */
class UtilisateurController extends Controller
{
    /** GET /admin/utilisateurs — Utilisateurs */
    public function index(): View
    {
        return view('admin.utilisateurs', [
            'titre' => 'Utilisateurs',
            'clients' => Client::query()->orderBy('nom_complet')->get(),
            'partenaires' => Partenaire::query()->orderBy('nom_complet')->get(),
        ]);
    }

    /** POST /api/admin/utilisateurs/{type}/{id}/bloquer — Bloquer un compte */
    public function bloquer(Request $request, string $type, string $id): JsonResponse
    {
        $compte = $this->trouverCompte($type, $id);
        $motif = trim((string) $request->input('motif', ''));

        if (! $compte) {
            return response()->json(['message' => 'Compte introuvable.'], 404);
        }

        $compte->statut_compte = 'bloque';
        $compte->save();

        if (strtolower($type) === 'partenaire') {
            DB::table('ANNONCE')
                ->where('id_partenaire', $compte->id_partenaire)
                ->update(['statut' => 'Archivee']);
        }

        return response()->json([
            'ok' => true,
            'message' => $motif !== '' ? 'Compte bloqué. Motif enregistré.' : 'Compte bloqué.',
            'statut' => 'bloque',
        ]);
    }

    /** POST /api/admin/utilisateurs/{type}/{id}/reactiver — Réactiver un compte */
    public function reactiver(Request $request, string $type, string $id): JsonResponse
    {
        $compte = $this->trouverCompte($type, $id);

        if (! $compte) {
            return response()->json(['message' => 'Compte introuvable.'], 404);
        }

        $compte->statut_compte = 'actif';
        $compte->save();

        return response()->json([
            'ok' => true,
            'message' => 'Compte réactivé.',
            'statut' => 'actif',
        ]);
    }

    private function trouverCompte(string $type, string $id): Client|Partenaire|null
    {
        $type = strtolower($type);

        if ($type === 'client') {
            return Client::query()->find($id);
        }

        if ($type === 'partenaire') {
            return Partenaire::query()->find($id);
        }

        return null;
    }
}

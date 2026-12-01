<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * BF-55 (priorité basse, pas encore de table)
 * Propriétaire : Lamiae
 */
class ReclamationController extends Controller
{
    /** GET /admin/reclamations — Réclamations */
    public function index(): View
    {
        $reclamations = Schema::hasTable('RECLAMATION')
            ? DB::table('RECLAMATION')
                ->orderByRaw("FIELD(statut, 'ouverte','en_cours','traitee')")
                ->orderByDesc('date_creation')
                ->get()
            : collect();

        return view('admin.reclamations', [
            'titre' => 'Réclamations',
            'reclamations' => $reclamations,
        ]);
    }

    public function traiter(Request $request, string $id): JsonResponse
    {
        if (! Schema::hasTable('RECLAMATION')) {
            return response()->json([
                'message' => 'La table des réclamations n’est pas encore initialisée.',
            ], 503);
        }

        $reclamation = DB::table('RECLAMATION')->where('id_reclamation', $id)->first();

        if (! $reclamation) {
            return response()->json(['message' => 'Réclamation introuvable.'], 404);
        }

        $valide = $request->validate([
            'traitement' => ['nullable', 'string', 'max:2000'],
            'statut' => ['required', 'in:en_cours,traitee'],
        ]);

        DB::table('RECLAMATION')->where('id_reclamation', $id)->update([
            'statut' => $valide['statut'],
            'traitement' => isset($valide['traitement']) ? trim($valide['traitement']) : null,
            'id_admin' => $request->user('admin')->id_admin,
            'date_traitement' => now(),
        ]);

        return response()->json(['ok' => true, 'message' => 'Réclamation mise à jour.']);
    }
}

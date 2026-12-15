<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reclamation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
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
        return view('admin.reclamations', [
            'titre' => 'Réclamations',
            'reclamations' => Reclamation::query()
                ->with(['conversation.annonce.partenaire', 'client', 'partenaire'])
                ->orderByDesc('date_reclamation')
                ->get(),
        ]);
    }

    public function creer(Request $request, string $id): JsonResponse
    {
        $validated = $request->validate([
            'motif' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:5000'],
        ]);

        $conversation = \App\Models\Conversation::query()->findOrFail((int) $id);
        $compteClient = auth('client')->check();
        $comptePartenaire = auth('partenaire')->check();

        if ($compteClient) {
            abort_unless($conversation->id_client === auth('client')->id(), 403);
            $idClient = auth('client')->id();
            $idPartenaire = null;
        } elseif ($comptePartenaire) {
            abort_unless($conversation->annonce && $conversation->annonce->id_partenaire === auth('partenaire')->id(), 403);
            $idClient = null;
            $idPartenaire = auth('partenaire')->id();
        } else {
            abort(403);
        }

        Reclamation::query()->create([
            'id_client' => $idClient,
            'id_partenaire' => $idPartenaire,
            'id_conversation' => $conversation->id_conversation,
            'motif' => $validated['motif'],
            'description' => $validated['description'],
            'statut' => Reclamation::STATUT_NOUVELLE,
        ]);

        return response()->json(['ok' => true, 'message' => 'Votre réclamation a été envoyée.'], 201);
    }

    public function mettreAJour(Request $request, string $id): JsonResponse
    {
        $validated = $request->validate([
            'statut' => ['required', 'in:Nouvelle,En cours,Traitee'],
        ]);

        $reclamation = Reclamation::query()->findOrFail((int) $id);
        $reclamation->statut = $validated['statut'];
        $reclamation->save();

        return response()->json(['ok' => true, 'message' => 'Le statut de la réclamation a été mis à jour.']);
    }
}

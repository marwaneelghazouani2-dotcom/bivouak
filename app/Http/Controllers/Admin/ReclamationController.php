<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reclamation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * BF-55 — Gestion des réclamations
 * Propriétaire : Lamiae
 */
class ReclamationController extends Controller
{
    /** GET /admin/reclamations — Réclamations */
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'statut' => ['nullable', Rule::in([
                Reclamation::STATUT_NOUVELLE,
                Reclamation::STATUT_EN_COURS,
                Reclamation::STATUT_TRAITE,
            ])],
            'recherche' => ['nullable', 'string', 'max:100'],
        ]);
        $recherche = trim($filters['recherche'] ?? '');

        $requete = Reclamation::query()
            ->with([
                'conversation.client',
                'conversation.annonce.partenaire',
                'client',
                'partenaire',
            ])
            ->orderByDesc('date_reclamation');

        if (! empty($filters['statut'])) {
            $requete->where('statut', $filters['statut']);
        }

        if ($recherche !== '') {
            $requete->where(function ($query) use ($recherche): void {
                $terme = '%'.$recherche.'%';
                $query->where('motif', 'like', $terme)
                    ->orWhere('description', 'like', $terme)
                    ->orWhere('id_conversation', 'like', $terme)
                    ->orWhereHas('client', fn ($clientQuery) => $clientQuery
                        ->where('surnom', 'like', $terme)
                        ->orWhere('nom_complet', 'like', $terme)
                        ->orWhere('email', 'like', $terme))
                    ->orWhereHas('partenaire', fn ($partenaireQuery) => $partenaireQuery
                        ->where('surnom', 'like', $terme)
                        ->orWhere('nom_complet', 'like', $terme)
                        ->orWhere('email', 'like', $terme));
            });
        }

        return view('admin.reclamations', [
            'titre' => 'Réclamations',
            'reclamations' => $requete->paginate(15)->withQueryString(),
            'compteurs' => Reclamation::query()
                ->selectRaw('statut, COUNT(*) AS total')
                ->groupBy('statut')
                ->pluck('total', 'statut'),
            'recherche' => $recherche,
            'statutSelectionne' => $filters['statut'] ?? '',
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

<?php

namespace App\Http\Controllers\Partenaire;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * CU13 - BF-29 - RG14
 * Proprietaire : Taha
 */
class DemandeController extends Controller
{
    /**
     * GET /partenaire/demandes
     * Afficher les demandes de reservation en attente.
     */
    public function index(): View
    {
        $demandes = $this->demandesEnAttente();

        return view('partenaire.demandes', [
            'titre' => 'Demandes de réservation',
            'demandes' => $demandes,
            'revision' => $this->revision($demandes),
        ]);
    }

    /**
     * GET /api/partenaire/demandes
     * Actualiser la liste des demandes sans recharger la page.
     */
    public function actualiser(): JsonResponse
    {
        $demandes = $this->demandesEnAttente();

        return response()->json([
            'revision' => $this->revision($demandes),
            'html' => view('partenaire.partials.liste-demandes', [
                'demandes' => $demandes,
            ])->render(),
        ]);
    }

    /**
     * POST /api/partenaire/demandes/{id}/accepter
     * Accepter une demande de reservation.
     */
    public function accepter(string $id): JsonResponse
    {
        $demande = $this->trouverDemandeDuPartenaire($id);

        if ($demande->statut !== Reservation::STATUT_EN_ATTENTE) {
            return response()->json([
                'message' => 'Cette demande a deja ete traitee.',
            ], 422);
        }

        $demande->statut = Reservation::STATUT_CONFIRMEE;
        $demande->date_confirmation = now();
        $demande->save();

        return response()->json([
            'ok' => true,
            'message' => 'La demande de reservation a ete acceptee.',
            'statut' => $demande->statut,
        ]);
    }

    /**
     * POST /api/partenaire/demandes/{id}/refuser
     * Refuser une demande de reservation.
     */
    public function refuser(string $id): JsonResponse
    {
        $demande = $this->trouverDemandeDuPartenaire($id);

        if ($demande->statut !== Reservation::STATUT_EN_ATTENTE) {
            return response()->json([
                'message' => 'Cette demande a deja ete traitee.',
            ], 422);
        }

        $demande->statut = Reservation::STATUT_REFUSEE;
        $demande->save();

        return response()->json([
            'ok' => true,
            'message' => 'La demande de reservation a ete refusee.',
            'statut' => $demande->statut,
        ]);
    }

    /**
     * Retrouver une reservation appartenant au partenaire connecte.
     */
    private function trouverDemandeDuPartenaire(string $id): Reservation
    {
        $partenaireId = Auth::guard('partenaire')->id();

        return Reservation::whereHas('annonce', function ($query) use ($partenaireId) {
            $query->where('id_partenaire', $partenaireId);
        })->findOrFail($id);
    }

    private function demandesEnAttente()
    {
        $partenaireId = Auth::guard('partenaire')->id();

        return Reservation::where('statut', Reservation::STATUT_EN_ATTENTE)
            ->whereHas('annonce', function ($query) use ($partenaireId) {
                $query->where('id_partenaire', $partenaireId);
            })
            ->with([
                'client',
                'annonce.photos' => fn ($requete) => $requete
                    ->orderByDesc('est_principale')
                    ->orderBy('num_photo'),
            ])
            ->orderByDesc('date_demande')
            ->get();
    }

    private function revision($demandes): string
    {
        return $demandes
            ->map(fn (Reservation $demande) => $demande->id_reservation.':'.$demande->statut)
            ->implode('|');
    }
}
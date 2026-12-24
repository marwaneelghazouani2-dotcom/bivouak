<?php

namespace App\Http\Controllers\Partenaire;

use App\Http\Controllers\Controller;
use App\Models\Annonce;
use App\Models\PeriodeIndisponible;
use App\Models\Reservation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * BF-30 - RG9, RG10
 * Proprietaire : Taha
 */
class DisponibiliteController extends Controller
{
    /**
     * GET /partenaire/disponibilites
     * Afficher les annonces et leurs periodes bloquees.
     */
    public function index(): View
    {
        $partenaireId = Auth::guard('partenaire')->id();

        $annonces = Annonce::where('id_partenaire', $partenaireId)
            ->where('statut', '!=', Annonce::STATUT_SUPPRIMEE)
            ->with([
                'photos' => fn ($query) => $query
                    ->orderByDesc('est_principale')
                    ->orderBy('num_photo'),
                'periodesIndisponibles' => fn ($query) => $query
                    ->orderBy('date_debut'),
            ])
            ->orderBy('titre')
            ->get();

        return view('partenaire.disponibilites', [
            'titre' => 'Gestion des disponibilités',
            'annonces' => $annonces,
        ]);
    }

    /**
     * POST /api/partenaire/disponibilites
     * Bloquer ou liberer une periode.
     */
    public function enregistrer(Request $request): JsonResponse
    {
        $donnees = $request->validate([
            'action' => 'required|in:bloquer,liberer',
        ]);

        $partenaireId = Auth::guard('partenaire')->id();

        // Liberer une periode existante.
        if ($donnees['action'] === 'liberer') {
            $donnees = $request->validate([
                'id_periode' => 'required|integer',
            ]);

            $periode = PeriodeIndisponible::whereHas(
                'annonce',
                function ($query) use ($partenaireId) {
                    $query->where('id_partenaire', $partenaireId);
                }
            )->findOrFail($donnees['id_periode']);

            $idPeriode = $periode->id_periode;

            $periode->delete();

            return response()->json([
                'ok' => true,
                'message' => 'La periode a ete liberee.',
                'id_periode' => $idPeriode,
            ]);
        }

        // Valider les donnees du nouveau blocage.
        $donnees = $request->validate([
            'id_annonce' => 'required|integer|exists:ANNONCE,id_annonce',
            'date_debut' => 'required|date|after_or_equal:today',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'motif' => 'nullable|string|max:255',
        ]);

        // Verifier que l'annonce appartient au partenaire connecte.
        $annonce = Annonce::where('id_partenaire', $partenaireId)
            ->findOrFail($donnees['id_annonce']);

        // Une annonce supprimee ou archivee ne peut pas recevoir
        // de nouvelle periode d'indisponibilite.
        if ($annonce->statut !== Annonce::STATUT_ACTIVE) {
            return response()->json([
                'message' => 'Impossible de bloquer une annonce qui n\'est pas active.',
            ], 422);
        }

        $dateDebut = $donnees['date_debut'];
        $dateFin = $donnees['date_fin'];

        // Verifier que la periode est comprise dans les dates
        // de disponibilite declarees pour cette annonce.
        if (
            $dateDebut < $annonce->date_debut_dispo->format('Y-m-d')
            || $dateFin > $annonce->date_fin_dispo->format('Y-m-d')
        ) {
            return response()->json([
                'message' => 'La periode choisie doit etre comprise dans les dates de disponibilite de l\'annonce.',
            ], 422);
        }

        // Verifier les reservations qui occupent deja la periode.
        $reservationExiste = Reservation::where(
            'id_annonce',
            $annonce->id_annonce
        )
            ->whereIn('statut', [
                Reservation::STATUT_EN_ATTENTE,
                Reservation::STATUT_CONFIRMEE,
                Reservation::STATUT_EN_COURS,
                Reservation::STATUT_TERMINEE,
            ])
            ->whereDate('date_debut', '<=', $dateFin)
            ->whereDate('date_fin', '>=', $dateDebut)
            ->exists();

        if ($reservationExiste) {
            return response()->json([
                'message' => 'Impossible de bloquer cette periode : une reservation occupe deja ces dates.',
            ], 422);
        }

        // Eviter le chevauchement avec une autre periode bloquee.
        $periodeExiste = PeriodeIndisponible::where(
            'id_annonce',
            $annonce->id_annonce
        )
            ->whereDate('date_debut', '<=', $dateFin)
            ->whereDate('date_fin', '>=', $dateDebut)
            ->exists();

        if ($periodeExiste) {
            return response()->json([
                'message' => 'Une periode d\'indisponibilite existe deja sur ces dates.',
            ], 422);
        }

        // Enregistrer la nouvelle periode d'indisponibilite.
        $periode = PeriodeIndisponible::create([
            'id_annonce' => $annonce->id_annonce,
            'date_debut' => $dateDebut,
            'date_fin' => $dateFin,
            'motif' => $donnees['motif'] ?? null,
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'La periode a ete bloquee avec succes.',
            'periode' => [
                'id_periode' => $periode->id_periode,
                'date_debut' => $periode->date_debut,
                'date_fin' => $periode->date_fin,
                'motif' => $periode->motif,
            ],
        ]);
    }
}

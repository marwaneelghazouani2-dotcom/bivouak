<?php

namespace App\Http\Controllers\Partenaire;

use App\Http\Controllers\Controller;
use App\Models\Annonce;
use App\Models\OptionPremium;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * CU10 - BF-25 - RG8
 * Propriétaire : Taha
 */
class PremiumController extends Controller
{
    /** POST /api/partenaire/annonces/{id}/premium - Activer l'option Premium */
    public function activer(Request $request, string $id): JsonResponse
    {
        $donnees = $request->validate([
            'duree_jours' => 'required|integer|in:7,15,30',
        ]);

        $annonce = Annonce::findOrFail($id);

        abort_if(
            (int) $annonce->id_partenaire !==
            (int) Auth::guard('partenaire')->id(),
            403
        );

        if ($annonce->statut !== Annonce::STATUT_ACTIVE) {
            return response()->json([
                'message' => "Seules les annonces actives peuvent bénéficier de l'option Premium.",
            ], 422);
        }

        $duree = (int) $donnees['duree_jours'];

        $dateDebut = today();
        $dateFin = $dateDebut->copy()->addDays($duree);

        // Vérifier qu'aucune période Premium ne chevauche la nouvelle période.
        $periodeExiste = OptionPremium::where(
            'id_annonce',
            $annonce->id_annonce
        )
            ->whereDate('date_debut', '<=', $dateFin->toDateString())
            ->whereDate('date_fin', '>=', $dateDebut->toDateString())
            ->exists();

        if ($periodeExiste) {
            return response()->json([
                'message' => 'Une période Premium couvre déjà cette période pour cette annonce.',
            ], 422);
        }

        try {
            $premium = OptionPremium::create([
                'id_annonce' => $annonce->id_annonce,
                'duree_jours' => $duree,
                'date_debut' => $dateDebut->toDateString(),
                'date_fin' => $dateFin->toDateString(),
            ]);
        } catch (QueryException $exception) {
            $messageErreur = $exception->getMessage();

            if (
                str_contains(
                    $messageErreur,
                    'Une option premium couvre déjà cette période (RG8)'
                )
                || str_contains(
                    $messageErreur,
                    'Option premium réservée aux annonces actives'
                )
            ) {
                return response()->json([
                    'message' => "Impossible d'activer cette période Premium. Une période peut déjà exister ou l'annonce n'est plus active.",
                ], 422);
            }

            throw $exception;
        }

        return response()->json([
            'ok' => true,
            'message' => 'Option Premium activée avec succès.',
            'premium' => [
                'id_premium' => $premium->id_premium,
                'duree_jours' => $premium->duree_jours,
                'date_debut' => $premium->date_debut->toDateString(),
                'date_fin' => $premium->date_fin->toDateString(),
            ],
        ]);
    }
}

<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Annonce;
use App\Models\Favori;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * BF-15
 * Propriétaire : Lina
 */
class FavoriController extends Controller
{
    /** GET /client/favoris — Mes favoris */
    public function index(): View
    {
        $idClient = Auth::guard('client')->id();
        $idAnnonces = Favori::where('id_client', $idClient)->pluck('id_annonce');
        $favoris = Annonce::from('V_ANNONCE_VISIBLE')
            ->whereIn('id_annonce', $idAnnonces)
            ->with('photos')
            ->orderByDesc('id_annonce')
            ->get();

        return view('client.favoris', [
            'titre'   => 'Mes favoris',
            'favoris' => $favoris,
        ]);
    }

    /** POST /api/client/favoris/{id} — Ajouter ou retirer un favori */
    public function basculer(Request $request, string $id): JsonResponse
    {
        $annonce = Annonce::from('V_ANNONCE_VISIBLE')
            ->where('id_annonce', $id)
            ->firstOrFail();
        $idClient = Auth::guard('client')->id();

        $estFavori = DB::transaction(function () use ($idClient, $annonce) {
            $favori = Favori::where('id_client', $idClient)
                ->where('id_annonce', $annonce->id_annonce)
                ->lockForUpdate()
                ->first();

            if ($favori) {
                Favori::where('id_client', $idClient)
                    ->where('id_annonce', $annonce->id_annonce)
                    ->delete();

                return false;
            }

            Favori::create([
                'id_client'  => $idClient,
                'id_annonce' => $annonce->id_annonce,
            ]);

            return true;
        });

        return response()->json([
            'ok'      => true,
            'favori'  => $estFavori,
            'message' => $estFavori ? 'Annonce ajoutée aux favoris.' : 'Annonce retirée des favoris.',
        ]);
    }
}

<?php

namespace App\Http\Controllers\Visiteur;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use App\Services\Carte;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * CU1 · BF-05 à BF-07 · RG10, RG24
 * Propriétaire : Lina
 */
class RechercheController extends Controller
{
    public function __construct(private readonly Carte $carte)
    {
    }

    /** GET /recherche — Recherche */
    public function index(): View
    {
        return view('visiteur.recherche', [
            'titre'      => 'Recherche',
            'categories' => Categorie::all(),
        ]);
    }

    /** GET /api/annonces — Résultats de recherche (liste et carte) */
    public function resultats(Request $request): JsonResponse
    {
        $donnees = $request->validate([
            'ville'      => 'nullable|string|max:100',
            'categorie'  => 'nullable|integer|exists:CATEGORIE,id_categorie',
            'prix_min'   => 'nullable|numeric|min:0',
            'prix_max'   => 'nullable|numeric|min:0',
            'note_min'   => 'nullable|integer|between:1,5',
            'note_partenaire_min' => 'nullable|integer|between:1,5',
            'date_debut' => 'nullable|date|required_with:date_fin',
            'date_fin'   => 'nullable|date|required_with:date_debut|after_or_equal:date_debut',
            'page'       => 'nullable|integer|min:1',
        ]);

        if (isset($donnees['prix_min'], $donnees['prix_max'])
            && $donnees['prix_max'] < $donnees['prix_min']) {
            return response()->json([
                'message' => 'Le prix max doit être supérieur ou égal au prix min.',
                'errors'  => ['prix_max' => ['Le prix max doit être supérieur ou égal au prix min.']],
            ], 422);
        }

        $requete = DB::table('V_ANNONCE_VISIBLE as a')
            ->join('PARTENAIRE as p', 'p.id_partenaire', '=', 'a.id_partenaire')
            ->leftJoin('V_NOTE_ANNONCE as n', 'n.id_annonce', '=', 'a.id_annonce')
            ->leftJoin('V_NOTE_PARTENAIRE as np', 'np.id_partenaire', '=', 'p.id_partenaire')
            ->select(
                'a.id_annonce',
                'a.titre',
                'a.prix_jour',
                'a.ville',
                'a.latitude',
                'a.longitude',
                'n.note_moyenne',
                'n.nb_avis',
                'p.surnom as proprietaire',
                'np.note_moyenne as note_proprietaire',
                'np.nb_avis as nb_avis_proprietaire'
            )
            ->selectSub(
                DB::table('PHOTO')
                    ->select('url')
                    ->whereColumn('PHOTO.id_annonce', 'a.id_annonce')
                    ->where('est_principale', true)
                    ->limit(1),
                'photo'
            );

        if (!empty($donnees['ville'])) {
            $requete->where('a.ville', 'like', '%' . $donnees['ville'] . '%');
        }
        if (!empty($donnees['categorie'])) {
            $requete->where('a.id_categorie', $donnees['categorie']);
        }
        if (isset($donnees['prix_min'])) {
            $requete->where('a.prix_jour', '>=', $donnees['prix_min']);
        }
        if (isset($donnees['prix_max'])) {
            $requete->where('a.prix_jour', '<=', $donnees['prix_max']);
        }
        if (isset($donnees['note_min'])) {
            $requete->where('n.note_moyenne', '>=', $donnees['note_min']);
        }
        if (isset($donnees['note_partenaire_min'])) {
            $requete->where('np.note_moyenne', '>=', $donnees['note_partenaire_min']);
        }

        if (isset($donnees['date_debut'], $donnees['date_fin'])) {
            $requete
                ->where('a.date_debut_dispo', '<=', $donnees['date_debut'])
                ->where('a.date_fin_dispo', '>=', $donnees['date_fin'])
                ->whereNotExists(function ($sousRequete) use ($donnees) {
                    $sousRequete->select('pi.id_periode')
                        ->from('PERIODE_INDISPONIBLE as pi')
                        ->whereColumn('pi.id_annonce', 'a.id_annonce')
                        ->where('pi.date_debut', '<=', $donnees['date_fin'])
                        ->where('pi.date_fin', '>=', $donnees['date_debut']);
                })
                ->whereNotExists(function ($sousRequete) use ($donnees) {
                    $sousRequete->select('r.id_reservation')
                        ->from('RESERVATION as r')
                        ->whereColumn('r.id_annonce', 'a.id_annonce')
                        ->whereIn('r.statut', ['En attente', 'Confirmee', 'En cours', 'Terminee'])
                        ->where('r.date_debut', '<=', $donnees['date_fin'])
                        ->where('r.date_fin', '>=', $donnees['date_debut']);
                });
        }

        $resultats = $requete
            ->orderByDesc('a.id_annonce')
            ->paginate(12);
        $annonces = collect($resultats->items());
        $points = $this->carte->points($annonces);

        $annonces->each(function (object $annonce): void {
            unset($annonce->latitude, $annonce->longitude);
        });

        return response()->json([
            'ok'             => true,
            'annonces'       => $annonces->values(),
            'points'         => $points,
            'page'           => $resultats->currentPage(),
            'derniere_page'  => $resultats->lastPage(),
            'total'          => $resultats->total(),
        ]);
    }
}
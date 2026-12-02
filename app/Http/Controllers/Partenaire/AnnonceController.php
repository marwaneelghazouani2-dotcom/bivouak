<?php

namespace App\Http\Controllers\Partenaire;

use App\Models\Annonce;
use App\Models\Categorie;
use App\Models\Photo;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * CU8, CU9 · BF-20 à BF-24, BF-31 · RG4 à RG6, RG13
 * Propriétaire : Taha
 */
class AnnonceController extends Controller
{
        /** GET /partenaire/annonces — Mes annonces */
    public function index(): View
    {
        return view('partenaire.annonces.index', [
            'titre' => 'Mes annonces',
            'annonces' => Annonce::where('id_partenaire', Auth::guard('partenaire')->id())->get(),
        ]);
    }

        /** GET /partenaire/annonces/creer — Déposer une annonce */
    public function creer(): View
    {
        return view('partenaire.annonces.formulaire', [
            'titre' => 'Déposer une annonce',
            'categories' => Categorie::all(),
        ]);
    }

    /** POST /partenaire/annonces — Déposer une annonce */
    public function enregistrer(Request $request): RedirectResponse
    {
        $donnees = $request->validate([
            'titre'            => 'required|string|max:150',
            'prix_jour'        => 'required|numeric|gt:0',
            'description'      => 'required|string',
            'ville'            => 'required|string|max:100',
            'latitude'         => 'required|numeric',
            'longitude'        => 'required|numeric',
            'date_debut_dispo' => 'required|date',
            'date_fin_dispo'   => 'required|date|after_or_equal:date_debut_dispo',
            'id_categorie'     => 'required|exists:CATEGORIE,id_categorie',
            'zone_livraison'   => 'required_if:livraison_possible,1|nullable|string|max:255',
            'tarif_livraison'  => 'required_if:livraison_possible,1|nullable|numeric|min:0',
            'photos'           => 'nullable|array',
            'photos.*'         => 'image|max:2048',
        ]);
        $donnees['id_partenaire']      = Auth::guard('partenaire')->id();
        $donnees['livraison_possible'] = $request->boolean('livraison_possible');

        $annonce = Annonce::create($donnees);

        foreach ($request->file('photos', []) as $i => $fichier) {
            $chemin = $fichier->store('annonces', 'public');
            Photo::create([
                'id_annonce'     => $annonce->id_annonce,
                'num_photo'      => $i + 1,
                'url'            => $chemin,
                'est_principale' => $i === 0,
            ]);
        }

        return redirect()->route('partenaire.annonces')->with('succes', 'Annonce déposée');
    }

    /** GET /partenaire/annonces/{id}/modifier — Modifier une annonce */
    public function modifier(string $id): View
    {
        return view('partenaire.annonces.formulaire', ['titre' => 'Modifier une annonce']);
    }

    /** POST /partenaire/annonces/{id} — Modifier une annonce */
    public function mettreAJour(Request $request, string $id): RedirectResponse
    {
        // TODO : valider avec $request->validate([...]), traiter, puis rediriger
        return redirect()->route('accueil');
    }

    /** POST /api/partenaire/annonces/{id}/archiver — Archiver */
    public function archiver(Request $request, string $id): JsonResponse
    {
        // TODO : valider, traiter, puis répondre en JSON
        return response()->json(['erreur' => 'Non implémenté : Archiver (CU8, CU9)'], 501);
    }

    /** POST /api/partenaire/annonces/{id}/reactiver — Réactiver */
    public function reactiver(Request $request, string $id): JsonResponse
    {
        // TODO : valider, traiter, puis répondre en JSON
        return response()->json(['erreur' => 'Non implémenté : Réactiver (CU8, CU9)'], 501);
    }
}

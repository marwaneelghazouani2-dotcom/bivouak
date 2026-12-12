<?php

namespace App\Http\Controllers\Partenaire;

use App\Http\Controllers\Controller;
use App\Models\Annonce;
use App\Models\Categorie;
use App\Models\Photo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * CU8, CU9 - BF-20 à BF-24, BF-31 - RG4 à RG6, RG13
 * Propriétaire : Taha
 */
class AnnonceController extends Controller
{
    /** GET /partenaire/annonces - Mes annonces */
    public function index(): View
    {
        return view('partenaire.annonces.index', [
            'titre' => 'Mes annonces',
            'annonces' => Annonce::where(
                'id_partenaire',
                Auth::guard('partenaire')->id()
            )
                ->where('statut', '!=', Annonce::STATUT_SUPPRIMEE)
                ->get(),
        ]);
    }

    /** GET /partenaire/annonces/creer - Déposer une annonce */
    public function creer(): View
    {
        return view('partenaire.annonces.formulaire', [
            'titre' => 'Déposer une annonce',
            'categories' => Categorie::all(),
        ]);
    }

    /** POST /partenaire/annonces - Déposer une annonce */
    public function enregistrer(Request $request): RedirectResponse
    {
        $donnees = $request->validate([
            'titre' => 'required|string|max:150',
            'prix_jour' => 'required|numeric|gt:0',
            'description' => 'required|string',
            'ville' => 'required|string|max:100',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'date_debut_dispo' => 'required|date',
            'date_fin_dispo' => 'required|date|after_or_equal:date_debut_dispo',
            'id_categorie' => 'required|exists:CATEGORIE,id_categorie',
            'livraison_possible' => 'nullable|boolean',
            'zone_livraison' => 'required_if:livraison_possible,1|nullable|string|max:255',
            'tarif_livraison' => 'required_if:livraison_possible,1|nullable|numeric|min:0',
            'photos' => 'nullable|array',
            'photos.*' => 'image|mimes:jpg,png,webp|max:2048',
        ]);

        $donnees['id_partenaire'] = Auth::guard('partenaire')->id();
        $donnees['livraison_possible'] = $request->boolean('livraison_possible');

        if (!$donnees['livraison_possible']) {
            $donnees['zone_livraison'] = null;
            $donnees['tarif_livraison'] = null;
        }

        $photos = $request->file('photos', []);

        unset($donnees['photos']);

        $annonce = Annonce::create($donnees);

        foreach ($photos as $i => $fichier) {
            $chemin = $fichier->store('annonces', 'public');

            Photo::create([
                'id_annonce' => $annonce->id_annonce,
                'num_photo' => $i + 1,
                'url' => $chemin,
                'est_principale' => $i === 0,
            ]);
        }

        return redirect()
            ->route('partenaire.annonces')
            ->with('succes', 'Annonce déposée');
    }

    /** GET /partenaire/annonces/{id}/modifier - Modifier une annonce */
    public function modifier(string $id): View
    {
        $annonce = Annonce::findOrFail($id);

        abort_if(
            (int) $annonce->id_partenaire !==
            (int) Auth::guard('partenaire')->id(),
            403
        );

        // Une annonce supprimée ne peut pas être modifiée.
        abort_if(
            $annonce->statut === Annonce::STATUT_SUPPRIMEE,
            404
        );

        return view('partenaire.annonces.formulaire', [
            'titre' => 'Modifier une annonce',
            'annonce' => $annonce,
            'categories' => Categorie::all(),
        ]);
    }

    /** POST /partenaire/annonces/{id} - Modifier une annonce */
    public function mettreAJour(
        Request $request,
        string $id
    ): RedirectResponse {
        // Récupérer l'annonce.
        $annonce = Annonce::findOrFail($id);

        // Vérifier que l'annonce appartient au partenaire connecté.
        abort_if(
            (int) $annonce->id_partenaire !==
            (int) Auth::guard('partenaire')->id(),
            403
        );

        // Une annonce supprimée ne peut pas être modifiée.
        abort_if(
            $annonce->statut === Annonce::STATUT_SUPPRIMEE,
            404
        );

        $donnees = $request->validate([
            'titre' => 'required|string|max:150',
            'description' => 'required|string',
            'prix_jour' => 'required|numeric|gt:0',
            'ville' => 'required|string|max:100',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'date_debut_dispo' => 'required|date',
            'date_fin_dispo' => 'required|date|after_or_equal:date_debut_dispo',
            'id_categorie' => 'required|exists:CATEGORIE,id_categorie',
            'livraison_possible' => 'nullable|boolean',
            'zone_livraison' => 'required_if:livraison_possible,1|nullable|string|max:255',
            'tarif_livraison' => 'required_if:livraison_possible,1|nullable|numeric|min:0',
            'photos' => 'nullable|array',
            'photos.*' => 'image|mimes:jpg,png,webp|max:2048',
        ]);

        $donnees['livraison_possible'] = $request->boolean('livraison_possible');

        if (!$donnees['livraison_possible']) {
            $donnees['zone_livraison'] = null;
            $donnees['tarif_livraison'] = null;
        }

        $photos = $request->file('photos', []);

        // Les photos sont gérées séparément de l'annonce.
        unset($donnees['photos']);

        $annonce->update($donnees);

        // Ajouter les nouvelles photos sans supprimer les anciennes.
        $numeroPhoto = (int) Photo::where(
            'id_annonce',
            $annonce->id_annonce
        )->max('num_photo');

        $aUnePhoto = Photo::where(
            'id_annonce',
            $annonce->id_annonce
        )->exists();

        foreach ($photos as $photo) {
            $numeroPhoto++;

            $chemin = $photo->store('annonces', 'public');

            Photo::create([
                'id_annonce' => $annonce->id_annonce,
                'num_photo' => $numeroPhoto,
                'url' => $chemin,
                'est_principale' => !$aUnePhoto && $numeroPhoto === 1,
            ]);

            $aUnePhoto = true;
        }

        return redirect()
            ->route('partenaire.annonces')
            ->with('succes', 'Annonce modifiée avec succès.');
    }

    /** POST /api/partenaire/annonces/{id}/archiver - Archiver */
    public function archiver(Request $request, string $id): JsonResponse
    {
        $annonce = Annonce::findOrFail($id);

        abort_if(
            (int) $annonce->id_partenaire !==
            (int) Auth::guard('partenaire')->id(),
            403
        );

        abort_if(
            $annonce->statut === Annonce::STATUT_SUPPRIMEE,
            404
        );

        $annonce->statut = Annonce::STATUT_ARCHIVEE;
        $annonce->save();

        return response()->json([
            'ok' => true,
            'message' => 'Annonce archivée avec succès.',
        ]);
    }

    /** POST /api/partenaire/annonces/{id}/reactiver - Réactiver */
    public function reactiver(Request $request, string $id): JsonResponse
    {
        $annonce = Annonce::findOrFail($id);

        abort_if(
            (int) $annonce->id_partenaire !==
            (int) Auth::guard('partenaire')->id(),
            403
        );

        abort_if(
            $annonce->statut === Annonce::STATUT_SUPPRIMEE,
            404
        );

        $annonce->statut = Annonce::STATUT_ACTIVE;
        $annonce->save();

        return response()->json([
            'ok' => true,
            'message' => 'Annonce réactivée avec succès.',
        ]);
    }
}

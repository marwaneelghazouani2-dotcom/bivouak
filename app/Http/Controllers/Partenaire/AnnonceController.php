<?php

namespace App\Http\Controllers\Partenaire;

use App\Models\Categorie;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
        return view('partenaire.annonces.index', ['titre' => 'Mes annonces']);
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
        $request->validate([
            'titre'   => 'required|string|max:150',
            'prix_jour' => 'required|numeric|gt:0',
        ]);
        return redirect()->route('accueil');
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

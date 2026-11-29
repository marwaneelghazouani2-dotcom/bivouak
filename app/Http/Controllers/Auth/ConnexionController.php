<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * CU3 · BF-04, BF-50 · RG1, RG3
 * Propriétaire : Ilyass
 */
class ConnexionController extends Controller
{
    /** GET /connexion — Se connecter */
    public function formulaire(): View
    {
        return view('auth.connexion', ['titre' => 'Se connecter']);
    }

    /** POST /connexion — Se connecter */
    public function verifier(Request $request): RedirectResponse
    {
        // TODO : valider avec $request->validate([...]), traiter, puis rediriger
        return redirect()->route('accueil');
    }

    /** GET /connexion/verification — Vérification en deux étapes */
    public function formulaireCode(): View
    {
        return view('auth.verification', ['titre' => 'Vérification en deux étapes']);
    }

    /** POST /connexion/verification — Vérification en deux étapes */
    public function verifierCode(Request $request): RedirectResponse
    {
        // TODO : valider avec $request->validate([...]), traiter, puis rediriger
        return redirect()->route('accueil');
    }

    /** POST /deconnexion — Déconnexion */
    public function deconnexion(Request $request): RedirectResponse
    {
        // TODO : valider avec $request->validate([...]), traiter, puis rediriger
        return redirect()->route('accueil');
    }
}

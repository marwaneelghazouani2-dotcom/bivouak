<?php
namespace App\Controllers\Auth;

use App\Core\Controller;

/**
 * CU3 · BF-04, BF-50 · RG1, RG3
 * Propriétaire : Ilyass
 */
class ConnexionController extends Controller
{
    /** GET /connexion — Se connecter */
    public function formulaire(): void
    {
        $this->render('auth/connexion/formulaire', ['title' => 'Se connecter']);
    }

    /** POST /connexion — Se connecter */
    public function verifier(): void
    {
        // TODO : traiter le formulaire puis rediriger
        $this->redirect('/');
    }

    /** GET /connexion/verification — Vérification en deux étapes */
    public function formulaireCode(): void
    {
        $this->render('auth/connexion/verification', ['title' => 'Vérification en deux étapes']);
    }

    /** POST /connexion/verification — Vérification en deux étapes */
    public function verifierCode(): void
    {
        // TODO : traiter le formulaire puis rediriger
        $this->redirect('/');
    }

    /** POST /deconnexion — Déconnexion */
    public function deconnexion(): void
    {
        // TODO : traiter le formulaire puis rediriger
        $this->redirect('/');
    }
}

<?php
namespace App\Controllers\Auth;

use App\Core\Controller;

/**
 * CU2 · BF-03 · RG2
 * Propriétaire : Ilyass
 */
class InscriptionController extends Controller
{
    /** GET /inscription — Créer un compte */
    public function formulaire(): void
    {
        $this->render('auth/inscription/formulaire', ['title' => 'Créer un compte']);
    }

    /** POST /inscription — Créer un compte */
    public function enregistrer(): void
    {
        // TODO : traiter le formulaire puis rediriger
        $this->redirect('/');
    }
}

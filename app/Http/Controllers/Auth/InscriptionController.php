<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * CU2 · BF-03 · RG2
 * Propriétaire : Ilyass
 */
class InscriptionController extends Controller
{
    /** GET /inscription — Créer un compte */
    public function formulaire(): View
    {
        return view('auth.inscription', ['titre' => 'Créer un compte']);
    }

    /** POST /inscription — Créer un compte */
    public function enregistrer(Request $request): RedirectResponse
    {
        // TODO : valider avec $request->validate([...]), traiter, puis rediriger
        return redirect()->route('accueil');
    }
}

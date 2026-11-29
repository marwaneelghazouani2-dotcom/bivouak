<?php

namespace App\Http\Controllers\Visiteur;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

/**
 * CU1 · BF-01, BF-02
 * Propriétaire : Lina
 */
class AccueilController extends Controller
{
    /** GET / — Accueil */
    public function index(): View
    {
        return view('visiteur.accueil', ['titre' => 'Accueil']);
    }
}

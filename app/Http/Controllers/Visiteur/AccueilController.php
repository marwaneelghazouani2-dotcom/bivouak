<?php

namespace App\Http\Controllers\Visiteur;

use App\Http\Controllers\Controller;
use App\Models\Annonce;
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
        $annonces = Annonce::from('V_ANNONCE_PREMIUM_ACTIVE')
            ->with('photos')
            ->orderByDesc('premium_jusqu_au')
            ->limit(6)
            ->get();

        return view('visiteur.accueil', [
            'titre'    => 'Accueil',
            'annonces' => $annonces,
        ]);
    }
}

<?php

namespace App\Http\Controllers\Partenaire;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

/**
 * BF-26
 * Propriétaire : Lina
 */
class ProfilController extends Controller
{
    /** GET /partenaire/profil — Mon profil et historique */
    public function afficher(): View
    {
        return view('partenaire.profil', ['titre' => 'Mon profil et historique']);
    }
}

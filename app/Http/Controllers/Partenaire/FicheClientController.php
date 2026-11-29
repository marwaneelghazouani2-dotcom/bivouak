<?php

namespace App\Http\Controllers\Partenaire;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

/**
 * CU11 · BF-27 · RG22
 * Propriétaire : Taha
 */
class FicheClientController extends Controller
{
    /** GET /partenaire/clients/{id} — Fiche client */
    public function afficher(string $id): View
    {
        return view('partenaire.fiche-client', ['titre' => 'Fiche client']);
    }
}

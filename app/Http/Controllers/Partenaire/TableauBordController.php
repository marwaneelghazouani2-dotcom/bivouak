<?php

namespace App\Http\Controllers\Partenaire;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

/**
 * BF-26
 * Propriétaire : Lina
 */
class TableauBordController extends Controller
{
    /** GET /partenaire — Espace partenaire */
    public function index(): View
    {
        return view('partenaire.tableau-bord', ['titre' => 'Espace partenaire']);
    }
}

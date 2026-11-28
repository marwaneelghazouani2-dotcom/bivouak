<?php
namespace App\Controllers\Visiteur;

use App\Core\Controller;

/**
 * CU1 · BF-05, BF-06, BF-07 · RG10, RG24
 * Propriétaire : Taha
 */
class RechercheController extends Controller
{
    /** GET /recherche — Recherche */
    public function index(): void
    {
        $this->render('visiteur/recherche/index', ['title' => 'Recherche']);
    }

    /** GET /api/annonces — Résultats (liste + carte) */
    public function resultats(): void
    {
        $this->aImplementer('CU1 – Résultats (liste + carte)');
    }
}

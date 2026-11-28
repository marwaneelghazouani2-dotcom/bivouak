<?php
namespace App\Controllers\Partenaire;

use App\Core\Controller;

/**
 * CU11 · BF-27 · RG22
 * Propriétaire : Ilyass
 */
class FicheClientController extends Controller
{
    /** GET /partenaire/clients/{id} — Fiche client */
    public function afficher(string $id): void
    {
        $this->render('partenaire/fiche-client/afficher', ['title' => 'Fiche client']);
    }
}

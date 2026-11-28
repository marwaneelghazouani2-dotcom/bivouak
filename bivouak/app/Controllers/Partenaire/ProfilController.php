<?php
namespace App\Controllers\Partenaire;

use App\Core\Controller;

/**
 * BF-26
 * Propriétaire : Lamiae
 */
class ProfilController extends Controller
{
    /** GET /partenaire/profil — Mon profil et historique */
    public function afficher(): void
    {
        $this->render('partenaire/profil/afficher', ['title' => 'Mon profil et historique']);
    }
}

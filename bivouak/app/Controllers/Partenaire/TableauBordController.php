<?php
namespace App\Controllers\Partenaire;

use App\Core\Controller;

/**
 * BF-26
 * Propriétaire : Lamiae
 */
class TableauBordController extends Controller
{
    /** GET /partenaire — Espace partenaire */
    public function index(): void
    {
        $this->render('partenaire/tableau-bord/index', ['title' => 'Espace partenaire']);
    }
}

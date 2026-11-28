<?php
namespace App\Controllers\Partenaire;

use App\Core\Controller;

/**
 * BF-30 · RG9, RG10
 * Propriétaire : Ilyass
 */
class DisponibiliteController extends Controller
{
    /** GET /partenaire/disponibilites — Disponibilités */
    public function index(): void
    {
        $this->render('partenaire/disponibilites/index', ['title' => 'Disponibilités']);
    }

    /** POST /api/partenaire/disponibilites — Bloquer / libérer des dates */
    public function enregistrer(): void
    {
        $this->aImplementer('BF-30 – Bloquer / libérer des dates');
    }
}

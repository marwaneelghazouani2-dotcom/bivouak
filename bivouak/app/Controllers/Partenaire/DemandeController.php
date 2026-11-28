<?php
namespace App\Controllers\Partenaire;

use App\Core\Controller;

/**
 * CU13 · BF-29 · RG14
 * Propriétaire : Ilyass
 */
class DemandeController extends Controller
{
    /** GET /partenaire/demandes — Demandes de réservation */
    public function index(): void
    {
        $this->render('partenaire/demandes/index', ['title' => 'Demandes de réservation']);
    }

    /** POST /api/partenaire/demandes/{id}/accepter — Accepter */
    public function accepter(string $id): void
    {
        $this->aImplementer('CU13 – Accepter');
    }

    /** POST /api/partenaire/demandes/{id}/refuser — Refuser */
    public function refuser(string $id): void
    {
        $this->aImplementer('CU13 – Refuser');
    }
}

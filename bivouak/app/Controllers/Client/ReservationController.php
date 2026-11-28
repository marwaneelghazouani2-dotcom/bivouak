<?php
namespace App\Controllers\Client;

use App\Core\Controller;

/**
 * CU4 · BF-09, BF-10, BF-14 · RG9 à RG14
 * Propriétaire : Ilyass
 */
class ReservationController extends Controller
{
    /** GET /client/reservations — Mes réservations */
    public function index(): void
    {
        $this->render('client/reservations/index', ['title' => 'Mes réservations']);
    }

    /** POST /api/client/reservations/montant — Calcul du montant (RG11) */
    public function calculerMontant(): void
    {
        $this->aImplementer('CU4 – Calcul du montant (RG11)');
    }

    /** POST /api/client/reservations — Demande de réservation */
    public function enregistrer(): void
    {
        $this->aImplementer('CU4 – Demande de réservation');
    }

    /** POST /api/client/reservations/{id}/annuler — Annuler une réservation */
    public function annuler(string $id): void
    {
        $this->aImplementer('CU4 – Annuler une réservation');
    }
}

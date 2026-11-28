<?php
namespace App\Controllers\Client;

use App\Core\Controller;

/**
 * CU7 · BF-13 · RG23
 * Propriétaire : Marouane
 */
class NotificationController extends Controller
{
    /** GET /client/notifications — Mes notifications */
    public function index(): void
    {
        $this->render('client/notifications/index', ['title' => 'Mes notifications']);
    }

    /** POST /api/client/notifications — Modifier les abonnements */
    public function mettreAJour(): void
    {
        $this->aImplementer('CU7 – Modifier les abonnements');
    }
}

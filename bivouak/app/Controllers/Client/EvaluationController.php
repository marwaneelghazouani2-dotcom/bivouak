<?php
namespace App\Controllers\Client;

use App\Core\Controller;

/**
 * CU6 · BF-12 · RG19, RG20
 * Propriétaire : Marouane
 */
class EvaluationController extends Controller
{
    /** GET /client/evaluations/{reservationId} — Évaluer la location */
    public function formulaire(string $reservationId): void
    {
        $this->render('client/evaluations/formulaire', ['title' => 'Évaluer la location']);
    }

    /** POST /api/client/evaluations — Enregistrer une évaluation */
    public function enregistrer(): void
    {
        $this->aImplementer('CU6 – Enregistrer une évaluation');
    }
}

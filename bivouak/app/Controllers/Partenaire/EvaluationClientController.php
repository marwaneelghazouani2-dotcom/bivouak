<?php
namespace App\Controllers\Partenaire;

use App\Core\Controller;

/**
 * CU12 · BF-28 · RG19, RG20
 * Propriétaire : Marouane
 */
class EvaluationClientController extends Controller
{
    /** POST /api/partenaire/evaluations — Évaluer un client */
    public function enregistrer(): void
    {
        $this->aImplementer('CU12 – Évaluer un client');
    }
}

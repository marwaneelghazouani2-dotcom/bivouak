<?php
namespace App\Controllers\Partenaire;

use App\Core\Controller;

/**
 * CU10 · BF-25 · RG8
 * Propriétaire : Taha
 */
class PremiumController extends Controller
{
    /** POST /api/partenaire/annonces/{id}/premium — Activer l'option premium */
    public function activer(string $id): void
    {
        $this->aImplementer('CU10 – Activer l\'option premium');
    }
}

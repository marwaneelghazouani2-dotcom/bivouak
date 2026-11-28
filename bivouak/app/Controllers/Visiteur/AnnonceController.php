<?php
namespace App\Controllers\Visiteur;

use App\Core\Controller;

/**
 * CU1 · BF-08 · RG24
 * Propriétaire : Taha
 */
class AnnonceController extends Controller
{
    /** GET /annonces/{id} — Détail d'une annonce */
    public function afficher(string $id): void
    {
        $this->render('visiteur/annonce/afficher', ['title' => 'Détail d\'une annonce']);
    }

    /** GET /api/annonces/{id}/disponibilites — Dates disponibles */
    public function disponibilites(string $id): void
    {
        $this->aImplementer('CU1 – Dates disponibles');
    }
}

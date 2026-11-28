<?php
namespace App\Controllers\Client;

use App\Core\Controller;

/**
 * BF-15
 * Propriétaire : Lamiae
 */
class FavoriController extends Controller
{
    /** GET /client/favoris — Mes favoris */
    public function index(): void
    {
        $this->render('client/favoris/index', ['title' => 'Mes favoris']);
    }

    /** POST /api/client/favoris/{annonceId} — Ajouter / retirer un favori */
    public function basculer(string $annonceId): void
    {
        $this->aImplementer('BF-15 – Ajouter / retirer un favori');
    }
}

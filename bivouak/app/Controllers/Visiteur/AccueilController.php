<?php
namespace App\Controllers\Visiteur;

use App\Core\Controller;

/**
 * CU1 · BF-01, BF-02
 * Propriétaire : Lina
 */
class AccueilController extends Controller
{
    /** GET / — Accueil */
    public function index(): void
    {
        $this->render('visiteur/accueil/index', ['title' => 'Accueil']);
    }

    /** GET /api/ping — Exemple AJAX (à supprimer) */
    public function ping(): void
    {
        $this->json(['ok' => true, 'message' => 'MVC + AJAX opérationnels', 'heure' => date('H:i:s')]);
    }
}

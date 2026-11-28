<?php
namespace App\Controllers\Admin;

use App\Core\Controller;

/**
 * BF-55 (priorité basse) : aucune table pour l'instant dans le MCD, à ajouter si la fonctionnalité est traitée.
 * Propriétaire : Taha
 */
class ReclamationController extends Controller
{
    /** GET /admin/reclamations — Réclamations */
    public function index(): void
    {
        $this->render('admin/reclamations/index', ['title' => 'Réclamations']);
    }
}

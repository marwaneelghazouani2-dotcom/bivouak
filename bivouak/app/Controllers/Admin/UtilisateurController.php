<?php
namespace App\Controllers\Admin;

use App\Core\Controller;

/**
 * CU19 · BF-52 · RG3
 * Propriétaire : Taha
 */
class UtilisateurController extends Controller
{
    /** GET /admin/utilisateurs — Utilisateurs */
    public function index(): void
    {
        $this->render('admin/utilisateurs/index', ['title' => 'Utilisateurs']);
    }

    /** POST /api/admin/utilisateurs/{id}/bloquer — Bloquer un compte */
    public function bloquer(string $id): void
    {
        $this->aImplementer('CU19 – Bloquer un compte');
    }

    /** POST /api/admin/utilisateurs/{id}/reactiver — Réactiver un compte */
    public function reactiver(string $id): void
    {
        $this->aImplementer('CU19 – Réactiver un compte');
    }
}

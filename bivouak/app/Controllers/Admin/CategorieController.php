<?php
namespace App\Controllers\Admin;

use App\Core\Controller;

/**
 * CU18 · BF-51
 * Propriétaire : Taha
 */
class CategorieController extends Controller
{
    /** GET /admin/categories — Catégories */
    public function index(): void
    {
        $this->render('admin/categories/index', ['title' => 'Catégories']);
    }

    /** POST /api/admin/categories — Ajouter une catégorie */
    public function enregistrer(): void
    {
        $this->aImplementer('CU18 – Ajouter une catégorie');
    }

    /** POST /api/admin/categories/{id} — Modifier une catégorie */
    public function mettreAJour(string $id): void
    {
        $this->aImplementer('CU18 – Modifier une catégorie');
    }

    /** POST /api/admin/categories/{id}/supprimer — Supprimer une catégorie */
    public function supprimer(string $id): void
    {
        $this->aImplementer('CU18 – Supprimer une catégorie');
    }
}

<?php
namespace App\Controllers\Admin;

use App\Core\Controller;

/**
 * CU20 · BF-53 · RG7
 * Propriétaire : Taha
 */
class ModerationController extends Controller
{
    /** GET /admin/moderation — Modération */
    public function index(): void
    {
        $this->render('admin/moderation/index', ['title' => 'Modération']);
    }

    /** POST /api/admin/annonces/{id}/supprimer — Supprimer une annonce */
    public function supprimerAnnonce(string $id): void
    {
        $this->aImplementer('CU20 – Supprimer une annonce');
    }

    /** POST /api/admin/commentaires/{id}/supprimer — Supprimer un commentaire */
    public function supprimerCommentaire(string $id): void
    {
        $this->aImplementer('CU20 – Supprimer un commentaire');
    }
}

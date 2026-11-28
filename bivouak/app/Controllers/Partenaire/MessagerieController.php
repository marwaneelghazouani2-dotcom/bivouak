<?php
namespace App\Controllers\Partenaire;

use App\Core\Controller;

/**
 * CU5 · BF-11, BF-40 · RG15
 * Propriétaire : Marouane
 */
class MessagerieController extends Controller
{
    /** GET /partenaire/messages — Messages */
    public function index(): void
    {
        $this->render('partenaire/messagerie/index', ['title' => 'Messages']);
    }

    /** POST /api/partenaire/conversations/{id}/messages — Envoyer un message */
    public function envoyer(string $id): void
    {
        $this->aImplementer('CU5 – Envoyer un message');
    }
}

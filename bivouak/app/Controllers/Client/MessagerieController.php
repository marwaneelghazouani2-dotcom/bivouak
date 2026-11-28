<?php
namespace App\Controllers\Client;

use App\Core\Controller;

/**
 * CU5 · BF-11, BF-40 · RG15
 * Propriétaire : Marouane
 */
class MessagerieController extends Controller
{
    /** GET /client/messages — Messages */
    public function index(): void
    {
        $this->render('client/messagerie/index', ['title' => 'Messages']);
    }

    /** GET /api/client/conversations/{id}/messages — Messages d'une conversation */
    public function messages(string $id): void
    {
        $this->aImplementer('CU5 – Messages d\'une conversation');
    }

    /** POST /api/client/conversations/{id}/messages — Envoyer un message */
    public function envoyer(string $id): void
    {
        $this->aImplementer('CU5 – Envoyer un message');
    }
}

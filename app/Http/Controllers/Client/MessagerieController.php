<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\MessagerieBaseController;
use App\Models\Annonce;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\Client;

/**
 * Messagerie côté client — CU5 · BF-11, BF-40 · RG15
 * index(), messages() et envoyer() sont hérités de MessagerieBaseController.
 * Propriétaire : Marouane
 */
class MessagerieController extends MessagerieBaseController
{
    protected function expediteur(): string
    {
        return Message::EXPEDITEUR_CLIENT;
    }

    /** Le client ne voit que ses propres conversations. */
    protected function conversationsAutorisees(): Builder
    {
        return Conversation::where('id_client', auth('client')->id());
    }

    protected function vue(): string
    {
        return 'client.messagerie';
    }

    /** Le client connecté. */
    protected function compte(): Model
    {
        return Client::findOrFail(auth('client')->id());
    }

    /**
     * POST /api/client/conversations — démarrer (ou retrouver) la conversation sur une annonce.
     * Appelé depuis la fiche d'une annonce (bouton « Contacter le partenaire »).
     */
    public function demarrer(Request $request): JsonResponse
    {
        $donnees = $request->validate(['id_annonce' => ['required', 'integer']]);

        $annonce = Annonce::where('id_annonce', $donnees['id_annonce'])
            ->where('statut', Annonce::STATUT_ACTIVE)
            ->firstOrFail();

        // Une seule conversation par client et par annonce (UNIQUE dans la table)
        $conversation = Conversation::firstOrCreate([
            'id_client' => auth('client')->id(),
            'id_annonce' => $annonce->id_annonce,
        ]);

        return response()->json([
            'ok' => true,
            'id_conversation' => $conversation->id_conversation,
            'url' => route('client.messages', ['conversation' => $conversation->id_conversation]),
        ], $conversation->wasRecentlyCreated ? 201 : 200);
    }
}
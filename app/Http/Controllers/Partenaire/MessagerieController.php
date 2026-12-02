<?php

namespace App\Http\Controllers\Partenaire;

use App\Http\Controllers\MessagerieBaseController;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Database\Eloquent\Builder;

/**
 * Messagerie côté partenaire — CU5 · BF-11, BF-40 · RG15
 * index(), messages() et envoyer() sont hérités de MessagerieBaseController.
 * Propriétaire : Marouane
 */
class MessagerieController extends MessagerieBaseController
{
    protected function expediteur(): string
    {
        return Message::EXPEDITEUR_PARTENAIRE;
    }

    /** Le partenaire voit les conversations qui portent sur SES annonces. */
    protected function conversationsAutorisees(): Builder
    {
        return Conversation::whereHas('annonce', function (Builder $requete) {
            $requete->where('id_partenaire', auth('partenaire')->id());
        });
    }

    protected function vue(): string
    {
        return 'partenaire.messagerie';
    }
}

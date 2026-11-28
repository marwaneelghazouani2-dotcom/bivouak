<?php
namespace App\Models;

use App\Core\Model;

/**
 * Conversation client / partenaire au sujet d'une annonce (BF-11, RG15)
 * Table : CONVERSATION · clé primaire : id_conversation
 * Propriétaire : Marouane
 */
class Conversation extends Model
{
    protected string $table = 'CONVERSATION';
    protected string $primaryKey = 'id_conversation';

    // TODO : méthodes d'accès (requêtes préparées uniquement)
}

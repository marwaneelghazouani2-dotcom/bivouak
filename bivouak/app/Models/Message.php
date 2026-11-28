<?php
namespace App\Models;

use App\Core\Model;

/**
 * Messages d'une conversation (clé composée)
 * Table : MESSAGE · clé primaire : id_conversation, num_message
 * Propriétaire : Marouane
 */
class Message extends Model
{
    protected string $table = 'MESSAGE';
    protected string $primaryKey = 'id_conversation';
    public const EXPEDITEUR_CLIENT = 'CLIENT';
    public const EXPEDITEUR_PARTENAIRE = 'PARTENAIRE';

    // TODO : méthodes d'accès (requêtes préparées uniquement)
}

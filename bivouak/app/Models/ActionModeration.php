<?php
namespace App\Models;

use App\Core\Model;

/**
 * Journal des actions de l'administrateur (CU19, CU20)
 * Table : ACTION_MODERATION · clé primaire : id_action
 * Propriétaire : Taha
 */
class ActionModeration extends Model
{
    protected string $table = 'ACTION_MODERATION';
    protected string $primaryKey = 'id_action';

    // TODO : méthodes d'accès (requêtes préparées uniquement)
}

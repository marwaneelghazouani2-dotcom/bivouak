<?php
namespace App\Models;

use App\Core\Model;

/**
 * Notifications envoyées aux clients (BF-13, BF-45, RG23)
 * Table : NOTIFICATION · clé primaire : id_notification
 * Propriétaire : Marouane
 */
class Notification extends Model
{
    protected string $table = 'NOTIFICATION';
    protected string $primaryKey = 'id_notification';

    // TODO : méthodes d'accès (requêtes préparées uniquement)
}

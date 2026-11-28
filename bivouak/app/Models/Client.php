<?php
namespace App\Models;

use App\Core\Model;

/**
 * Comptes client (RG2, RG3, BF-13 : notifications_actives)
 * Table : CLIENT · clé primaire : id_client
 * Propriétaire : Ilyass
 */
class Client extends Model
{
    protected string $table = 'CLIENT';
    protected string $primaryKey = 'id_client';
    public const STATUT_ACTIF = 'actif';
    public const STATUT_BLOQUE = 'bloque';

    // TODO : méthodes d'accès (requêtes préparées uniquement)
}

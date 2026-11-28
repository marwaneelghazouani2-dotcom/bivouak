<?php
namespace App\Models;

use App\Core\Model;

/**
 * Comptes administrateur (BF-50)
 * Table : ADMINISTRATEUR · clé primaire : id_admin
 * Propriétaire : Ilyass
 */
class Administrateur extends Model
{
    protected string $table = 'ADMINISTRATEUR';
    protected string $primaryKey = 'id_admin';

    // TODO : méthodes d'accès (requêtes préparées uniquement)
}

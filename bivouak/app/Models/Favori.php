<?php
namespace App\Models;

use App\Core\Model;

/**
 * Annonces en favoris (BF-15, clé composée)
 * Table : FAVORI · clé primaire : id_client, id_annonce
 * Propriétaire : Lamiae
 */
class Favori extends Model
{
    protected string $table = 'FAVORI';
    protected string $primaryKey = 'id_client';

    // TODO : méthodes d'accès (requêtes préparées uniquement)
}

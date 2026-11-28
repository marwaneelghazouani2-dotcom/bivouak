<?php
namespace App\Models;

use App\Core\Model;

/**
 * Photos d'une annonce, dont une principale (clé composée)
 * Table : PHOTO · clé primaire : id_annonce, num_photo
 * Propriétaire : Taha
 */
class Photo extends Model
{
    protected string $table = 'PHOTO';
    protected string $primaryKey = 'id_annonce';

    // TODO : méthodes d'accès (requêtes préparées uniquement)
}

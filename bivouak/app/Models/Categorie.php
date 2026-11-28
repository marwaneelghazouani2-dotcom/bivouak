<?php
namespace App\Models;

use App\Core\Model;

/**
 * Catégories d'objets (BF-51, RG4)
 * Table : CATEGORIE · clé primaire : id_categorie
 * Propriétaire : Taha
 */
class Categorie extends Model
{
    protected string $table = 'CATEGORIE';
    protected string $primaryKey = 'id_categorie';

    // TODO : méthodes d'accès (requêtes préparées uniquement)
}

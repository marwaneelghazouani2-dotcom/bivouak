<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Catégorie d'objets (BF-51, RG4)
 * Table : CATEGORIE
 * Propriétaire : Lamiae
 */
class Categorie extends Model
{
    protected $table = 'CATEGORIE';
    protected $primaryKey = 'id_categorie';
    public $timestamps = false;

    // TODO : $fillable, relations (belongsTo, hasMany) et méthodes métier
}

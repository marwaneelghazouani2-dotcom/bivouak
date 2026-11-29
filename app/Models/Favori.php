<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Annonce en favori (BF-15, clé composée id_client + id_annonce)
 * Table : FAVORI
 * Propriétaire : Lina
 */
class Favori extends Model
{
    protected $table = 'FAVORI';
    // Clé primaire composée : Eloquent ne la gère pas, utiliser where(...) pour lire et modifier
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;

    // TODO : $fillable, relations (belongsTo, hasMany) et méthodes métier
}

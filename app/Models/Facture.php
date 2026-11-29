<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Facture PDF après la location (BF-48)
 * Table : FACTURE
 * Propriétaire : Lamiae
 */
class Facture extends Model
{
    protected $table = 'FACTURE';
    protected $primaryKey = 'id_facture';
    public $timestamps = false;

    // TODO : $fillable, relations (belongsTo, hasMany) et méthodes métier
}

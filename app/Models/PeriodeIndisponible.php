<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Dates bloquées par le partenaire (BF-30)
 * Table : PERIODE_INDISPONIBLE
 * Propriétaire : Taha
 */
class PeriodeIndisponible extends Model
{
    protected $table = 'PERIODE_INDISPONIBLE';
    protected $primaryKey = 'id_periode';
    public $timestamps = false;

    // TODO : $fillable, relations (belongsTo, hasMany) et méthodes métier
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Option premium (BF-25, RG8)
 * Table : OPTION_PREMIUM
 * Propriétaire : Taha
 */
class OptionPremium extends Model
{
    protected $table = 'OPTION_PREMIUM';
    protected $primaryKey = 'id_premium';
    public $timestamps = false;

    public const DUREES_JOURS = [7, 15, 30];
    // TODO : $fillable, relations (belongsTo, hasMany) et méthodes métier
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Notification envoyée à un client (BF-13, BF-45, RG23)
 * Table : NOTIFICATION
 * Propriétaire : Marouane
 */
class Notification extends Model
{
    protected $table = 'NOTIFICATION';
    protected $primaryKey = 'id_notification';
    public $timestamps = false;

    // TODO : $fillable, relations (belongsTo, hasMany) et méthodes métier
}

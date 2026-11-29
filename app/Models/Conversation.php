<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Conversation client / partenaire (BF-11, RG15)
 * Table : CONVERSATION
 * Propriétaire : Marouane
 */
class Conversation extends Model
{
    protected $table = 'CONVERSATION';
    protected $primaryKey = 'id_conversation';
    public $timestamps = false;

    // TODO : $fillable, relations (belongsTo, hasMany) et méthodes métier
}

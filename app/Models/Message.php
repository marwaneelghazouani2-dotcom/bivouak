<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Message d'une conversation (clé composée id_conversation + num_message)
 * Table : MESSAGE
 * Propriétaire : Marouane
 */
class Message extends Model
{
    protected $table = 'MESSAGE';
    // Clé primaire composée : Eloquent ne la gère pas, utiliser where(...) pour lire et modifier
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;

    public const EXPEDITEUR_CLIENT = 'CLIENT';
    public const EXPEDITEUR_PARTENAIRE = 'PARTENAIRE';
    // TODO : $fillable, relations (belongsTo, hasMany) et méthodes métier
}

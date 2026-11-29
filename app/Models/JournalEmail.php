<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Journal des emails de l'agent (section 9, fiabilité)
 * Table : JOURNAL_EMAIL
 * Propriétaire : Marouane
 */
class JournalEmail extends Model
{
    protected $table = 'JOURNAL_EMAIL';
    protected $primaryKey = 'id_email';
    public $timestamps = false;

    public const STATUT_ENVOYE = 'envoye';
    public const STATUT_ECHEC = 'echec';
    public const STATUT_EN_ATTENTE = 'en_attente';
    // TODO : $fillable, relations (belongsTo, hasMany) et méthodes métier
}

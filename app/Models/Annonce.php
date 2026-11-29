<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Annonce (section 5.3, RG4 à RG7, cycle de vie 8.2). Recherche : vue V_ANNONCE_VISIBLE
 * Table : ANNONCE
 * Propriétaire : Taha
 */
class Annonce extends Model
{
    protected $table = 'ANNONCE';
    protected $primaryKey = 'id_annonce';
    public $timestamps = false;

    public const STATUT_ACTIVE = 'Active';
    public const STATUT_ARCHIVEE = 'Archivee';
    public const STATUT_SUPPRIMEE = 'Supprimee';
    // TODO : $fillable, relations (belongsTo, hasMany) et méthodes métier
}

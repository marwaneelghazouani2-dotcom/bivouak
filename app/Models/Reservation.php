<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Réservation (RG9 à RG14, cycle de vie 8.1). Montant : vue V_RESERVATION_MONTANT
 * Table : RESERVATION
 * Propriétaire : Ilyass
 */
class Reservation extends Model
{
    protected $table = 'RESERVATION';
    protected $primaryKey = 'id_reservation';
    public $timestamps = false;

    public const STATUT_EN_ATTENTE = 'En attente';
    public const STATUT_CONFIRMEE = 'Confirmee';
    public const STATUT_EN_COURS = 'En cours';
    public const STATUT_TERMINEE = 'Terminee';
    public const STATUT_REFUSEE = 'Refusee';
    public const STATUT_ANNULEE = 'Annulee';
    // TODO : $fillable, relations (belongsTo, hasMany) et méthodes métier
}

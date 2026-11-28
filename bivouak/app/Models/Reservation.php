<?php
namespace App\Models;

use App\Core\Model;

/**
 * Réservations (RG9 à RG14, cycle de vie 8.1). Contrôles faits aussi par les triggers SQL ; montant dans la vue V_RESERVATION_MONTANT (RG11)
 * Table : RESERVATION · clé primaire : id_reservation
 * Propriétaire : Ilyass
 */
class Reservation extends Model
{
    protected string $table = 'RESERVATION';
    protected string $primaryKey = 'id_reservation';
    public const STATUT_EN_ATTENTE = 'En attente';
    public const STATUT_CONFIRMEE = 'Confirmee';
    public const STATUT_EN_COURS = 'En cours';
    public const STATUT_TERMINEE = 'Terminee';
    public const STATUT_REFUSEE = 'Refusee';
    public const STATUT_ANNULEE = 'Annulee';

    // TODO : méthodes d'accès (requêtes préparées uniquement)
}

<?php
namespace App\Models;

use App\Core\Model;

/**
 * Annonces (section 5.3, RG4 à RG7, cycle de vie 8.2). Recherche : vue V_ANNONCE_VISIBLE ; accueil : V_ANNONCE_PREMIUM_ACTIVE ; note : V_NOTE_ANNONCE
 * Table : ANNONCE · clé primaire : id_annonce
 * Propriétaire : Taha
 */
class Annonce extends Model
{
    protected string $table = 'ANNONCE';
    protected string $primaryKey = 'id_annonce';
    public const STATUT_ACTIVE = 'Active';
    public const STATUT_ARCHIVEE = 'Archivee';
    public const STATUT_SUPPRIMEE = 'Supprimee';

    // TODO : méthodes d'accès (requêtes préparées uniquement)
}

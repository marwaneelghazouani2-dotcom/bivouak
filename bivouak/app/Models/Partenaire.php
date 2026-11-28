<?php
namespace App\Models;

use App\Core\Model;

/**
 * Comptes partenaire (RG2, RG3)
 * Table : PARTENAIRE · clé primaire : id_partenaire
 * Propriétaire : Ilyass
 */
class Partenaire extends Model
{
    protected string $table = 'PARTENAIRE';
    protected string $primaryKey = 'id_partenaire';
    public const STATUT_ACTIF = 'actif';
    public const STATUT_BLOQUE = 'bloque';

    // TODO : méthodes d'accès (requêtes préparées uniquement)
}

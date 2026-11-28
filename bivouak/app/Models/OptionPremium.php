<?php
namespace App\Models;

use App\Core\Model;

/**
 * Option premium (BF-25, RG8)
 * Table : OPTION_PREMIUM · clé primaire : id_premium
 * Propriétaire : Taha
 */
class OptionPremium extends Model
{
    protected string $table = 'OPTION_PREMIUM';
    protected string $primaryKey = 'id_premium';
    public const DUREES_JOURS = [7, 15, 30];

    // TODO : méthodes d'accès (requêtes préparées uniquement)
}

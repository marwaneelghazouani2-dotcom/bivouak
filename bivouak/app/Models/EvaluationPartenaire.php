<?php
namespace App\Models;

use App\Core\Model;

/**
 * Avis du partenaire sur le client (CU12, RG19 à RG22). Note : V_NOTE_CLIENT
 * Table : EVALUATION_PARTENAIRE · clé primaire : id_eval_partenaire
 * Propriétaire : Marouane
 */
class EvaluationPartenaire extends Model
{
    protected string $table = 'EVALUATION_PARTENAIRE';
    protected string $primaryKey = 'id_eval_partenaire';
    public const PUBLICATION_EN_ATTENTE = 'En attente';
    public const PUBLICATION_PUBLIE = 'Publie';
    public const PUBLICATION_MASQUE = 'Masque';

    // TODO : méthodes d'accès (requêtes préparées uniquement)
}

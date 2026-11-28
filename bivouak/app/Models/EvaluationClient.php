<?php
namespace App\Models;

use App\Core\Model;

/**
 * Avis du client sur l'objet et le partenaire (CU6, RG19 à RG22). Notes : V_NOTE_PARTENAIRE, V_NOTE_ANNONCE
 * Table : EVALUATION_CLIENT · clé primaire : id_eval_client
 * Propriétaire : Marouane
 */
class EvaluationClient extends Model
{
    protected string $table = 'EVALUATION_CLIENT';
    protected string $primaryKey = 'id_eval_client';
    public const PUBLICATION_EN_ATTENTE = 'En attente';
    public const PUBLICATION_PUBLIE = 'Publie';
    public const PUBLICATION_MASQUE = 'Masque';

    // TODO : méthodes d'accès (requêtes préparées uniquement)
}

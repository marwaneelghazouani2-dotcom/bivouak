<?php
namespace App\Models;

use App\Core\Model;

/**
 * Journal des emails envoyés par l'agent (section 9, fiabilité)
 * Table : JOURNAL_EMAIL · clé primaire : id_email
 * Propriétaire : Marouane
 */
class JournalEmail extends Model
{
    protected string $table = 'JOURNAL_EMAIL';
    protected string $primaryKey = 'id_email';
    public const STATUT_ENVOYE = 'envoye';
    public const STATUT_ECHEC = 'echec';
    public const STATUT_EN_ATTENTE = 'en_attente';

    // TODO : méthodes d'accès (requêtes préparées uniquement)
}

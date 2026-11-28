<?php
namespace App\Models;

use App\Core\Model;

/**
 * Dates bloquées par le partenaire (BF-30)
 * Table : PERIODE_INDISPONIBLE · clé primaire : id_periode
 * Propriétaire : Ilyass
 */
class PeriodeIndisponible extends Model
{
    protected string $table = 'PERIODE_INDISPONIBLE';
    protected string $primaryKey = 'id_periode';

    // TODO : méthodes d'accès (requêtes préparées uniquement)
}

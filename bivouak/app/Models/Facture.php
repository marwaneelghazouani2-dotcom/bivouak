<?php
namespace App\Models;

use App\Core\Model;

/**
 * Factures PDF après la location (BF-48)
 * Table : FACTURE · clé primaire : id_facture
 * Propriétaire : Marouane
 */
class Facture extends Model
{
    protected string $table = 'FACTURE';
    protected string $primaryKey = 'id_facture';

    // TODO : méthodes d'accès (requêtes préparées uniquement)
}

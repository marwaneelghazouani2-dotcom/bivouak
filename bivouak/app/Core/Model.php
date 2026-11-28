<?php
namespace App\Core;

use PDO;

/**
 * Modèle de base. Règle d'équipe : uniquement des requêtes préparées.
 */
abstract class Model
{
    protected PDO $db;
    protected string $table = '';
    protected string $primaryKey = 'id';

    public function __construct()
    {
        $this->db = Database::get();
    }
}

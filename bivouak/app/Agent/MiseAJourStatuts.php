<?php
namespace App\Agent;

/**
 * Cycle de vie 8.1 : Confirmée → En cours → Terminée selon les dates
 * Propriétaire : Ilyass
 */
class MiseAJourStatuts implements Tache
{
    public function executer(): void
    {
        // TODO
        echo "[agent] MiseAJourStatuts : à implémenter" . PHP_EOL;
    }
}

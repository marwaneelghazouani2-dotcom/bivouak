<?php
namespace App\Agent;

/**
 * BF-48 (priorité basse) : facture PDF après la location
 * Propriétaire : Marouane
 */
class FacturesPdf implements Tache
{
    public function executer(): void
    {
        // TODO
        echo "[agent] FacturesPdf : à implémenter" . PHP_EOL;
    }
}

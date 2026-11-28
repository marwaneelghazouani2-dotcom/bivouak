<?php
namespace App\Agent;

/**
 * Une tâche automatique de l'agent spécialisé (section 5.4).
 */
interface Tache
{
    public function executer(): void;
}

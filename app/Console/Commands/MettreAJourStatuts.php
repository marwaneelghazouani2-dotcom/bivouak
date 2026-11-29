<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

/**
 * Agent spécialisé — Passe les réservations Confirmée → En cours → Terminée selon les dates (8.1)
 * Lancer à la main : php artisan agent:statuts
 * Propriétaire : Ilyass
 */
class MettreAJourStatuts extends Command
{
    protected $signature = 'agent:statuts';

    protected $description = 'Passe les réservations Confirmée → En cours → Terminée selon les dates (8.1)';

    public function handle(): int
    {
        // TODO
        $this->info('agent:statuts : à implémenter');

        return self::SUCCESS;
    }
}

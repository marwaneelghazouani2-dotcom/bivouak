<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

/**
 * Agent spécialisé — Génère les factures PDF après la location (BF-48)
 * Lancer à la main : php artisan agent:factures
 * Propriétaire : Lamiae
 */
class GenererFactures extends Command
{
    protected $signature = 'agent:factures';

    protected $description = 'Génère les factures PDF après la location (BF-48)';

    public function handle(): int
    {
        // TODO
        $this->info('agent:factures : à implémenter');

        return self::SUCCESS;
    }
}

<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

/**
 * Agent spécialisé — Rappels avant le début et la fin de la location (BF-47)
 * Lancer à la main : php artisan agent:rappels
 * Propriétaire : Ilyass
 */
class EnvoyerRappels extends Command
{
    protected $signature = 'agent:rappels';

    protected $description = 'Rappels avant le début et la fin de la location (BF-47)';

    public function handle(): int
    {
        // TODO
        $this->info('agent:rappels : à implémenter');

        return self::SUCCESS;
    }
}

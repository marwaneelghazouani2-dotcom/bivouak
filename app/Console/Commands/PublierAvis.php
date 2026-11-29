<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

/**
 * Agent spécialisé — Publie les avis selon RG21
 * Lancer à la main : php artisan agent:publication-avis
 * Propriétaire : Lamiae
 */
class PublierAvis extends Command
{
    protected $signature = 'agent:publication-avis';

    protected $description = 'Publie les avis selon RG21';

    public function handle(): int
    {
        // TODO
        $this->info('agent:publication-avis : à implémenter');

        return self::SUCCESS;
    }
}

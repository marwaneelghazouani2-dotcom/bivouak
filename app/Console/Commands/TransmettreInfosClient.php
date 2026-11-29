<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

/**
 * Agent spécialisé — Envoie au partenaire les coordonnées du client après confirmation (CU14, RG16)
 * Lancer à la main : php artisan agent:infos-client
 * Propriétaire : Marouane
 */
class TransmettreInfosClient extends Command
{
    protected $signature = 'agent:infos-client';

    protected $description = 'Envoie au partenaire les coordonnées du client après confirmation (CU14, RG16)';

    public function handle(): int
    {
        // TODO
        $this->info('agent:infos-client : à implémenter');

        return self::SUCCESS;
    }
}

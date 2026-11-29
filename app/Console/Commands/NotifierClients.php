<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

/**
 * Agent spécialisé — Prévient les clients abonnés des nouvelles annonces (CU17, RG23)
 * Lancer à la main : php artisan agent:notifications
 * Propriétaire : Marouane
 */
class NotifierClients extends Command
{
    protected $signature = 'agent:notifications';

    protected $description = 'Prévient les clients abonnés des nouvelles annonces (CU17, RG23)';

    public function handle(): int
    {
        // TODO
        $this->info('agent:notifications : à implémenter');

        return self::SUCCESS;
    }
}

<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

/**
 * Agent spécialisé — Retire les annonces de l'accueil à la fin du premium (BF-46, RG8)
 * Lancer à la main : php artisan agent:premium
 * Propriétaire : Taha
 */
class ExpirerPremium extends Command
{
    protected $signature = 'agent:premium';

    protected $description = 'Retire les annonces de l\'accueil à la fin du premium (BF-46, RG8)';

    public function handle(): int
    {
        // TODO
        $this->info('agent:premium : à implémenter');

        return self::SUCCESS;
    }
}

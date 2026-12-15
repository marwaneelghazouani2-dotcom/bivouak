<?php

namespace App\Console\Commands;

use App\Models\OptionPremium;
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
        // La vue V_ANNONCE_PREMIUM_ACTIVE ne garde que les périodes en cours.
        // Une annonce quitte donc l'accueil automatiquement à la fin du Premium.
        // L'agent constate les périodes échues et conserve l'historique.
        $echues = OptionPremium::whereDate('date_fin', '<', today())->count();

        $this->info("agent:premium : $echues période(s) premium échue(s)");

        return self::SUCCESS;
    }
}

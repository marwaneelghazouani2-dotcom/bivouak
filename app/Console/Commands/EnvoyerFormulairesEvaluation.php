<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

/**
 * Agent spécialisé — Formulaires d'évaluation et relances J+2, J+5 (CU15, RG17, RG18)
 * Lancer à la main : php artisan agent:evaluations
 * Propriétaire : Lamiae
 */
class EnvoyerFormulairesEvaluation extends Command
{
    protected $signature = 'agent:evaluations';

    protected $description = 'Formulaires d\'évaluation et relances J+2, J+5 (CU15, RG17, RG18)';

    public function handle(): int
    {
        // TODO
        $this->info('agent:evaluations : à implémenter');

        return self::SUCCESS;
    }
}

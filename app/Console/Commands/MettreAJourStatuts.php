<?php

namespace App\Console\Commands;

use App\Models\Reservation;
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
        $aujourdhui = now()->toDateString();

        // 1. Confirmée → En cours : la location a commencé
        $demarrees = Reservation::where('statut', Reservation::STATUT_CONFIRMEE)
            ->where('date_debut', '<=', $aujourdhui)
            ->update(['statut' => Reservation::STATUT_EN_COURS]);

        // 2. En cours → Terminée : la date de fin est dépassée
        //    (fait après l'étape 1, donc une location dont l'agent a raté
        //    une exécution passe quand même par « En cours » puis « Terminée »)
        $terminees = Reservation::where('statut', Reservation::STATUT_EN_COURS)
            ->where('date_fin', '<', $aujourdhui)
            ->update(['statut' => Reservation::STATUT_TERMINEE]);

        $this->info("agent:statuts : {$demarrees} passée(s) en cours, {$terminees} terminée(s).");

        return self::SUCCESS;
    }
}
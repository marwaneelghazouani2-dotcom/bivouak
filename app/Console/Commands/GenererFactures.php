<?php

namespace App\Console\Commands;

use App\Models\Reservation;
use App\Services\Factures;
use Illuminate\Console\Command;
use Throwable;

/**
 * Agent spécialisé — Génère les factures PDF après la location (BF-48)
 * Le PDF est créé par le service Factures (disque « public », nom aléatoire).
 * Lancer à la main : php artisan agent:factures
 * Propriétaire : Lamiae
 */
class GenererFactures extends Command
{
    protected $signature = 'agent:factures';

    protected $description = 'Génère les factures PDF après la location (BF-48)';

    public function handle(): int
    {
        $generes = 0;
        $rates = 0;

        Reservation::query()
            ->where('statut', Reservation::STATUT_TERMINEE)
            ->with(['client', 'annonce.partenaire'])
            ->whereDoesntHave('facture')
            ->chunkById(100, function ($reservations) use (&$generes, &$rates) {
                foreach ($reservations as $reservation) {
                    try {
                        Factures::pourReservation($reservation);
                        $generes++;
                    } catch (Throwable $erreur) {
                        report($erreur);          // une facture ratée n'empêche pas les suivantes
                        $rates++;
                    }
                }
            }, 'id_reservation');

        $this->info("{$generes} facture(s) générée(s), {$rates} échec(s).");
        return self::SUCCESS;
    }
}

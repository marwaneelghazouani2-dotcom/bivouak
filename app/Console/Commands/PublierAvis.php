<?php

namespace App\Console\Commands;

use App\Models\EvaluationClient;
use App\Models\EvaluationPartenaire;
use App\Models\Reservation;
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
        $limite = now()->copy()->subWeek()->startOfDay();
        $publies = 0;

        Reservation::query()
            ->where('statut', Reservation::STATUT_TERMINEE)
            ->with(['evaluationClient', 'evaluationPartenaire'])
            ->chunkById(100, function ($reservations) use (&$publies, $limite) {
                foreach ($reservations as $reservation) {
                    $avisClient = $reservation->evaluationClient;
                    $avisPartenaire = $reservation->evaluationPartenaire;
                    $deuxAvis = $avisClient && $avisPartenaire;
                    $delaiExpire = \Carbon\Carbon::parse($reservation->date_fin)->startOfDay()->lte($limite);

                    if ($deuxAvis || $delaiExpire) {
                        foreach ([$avisClient, $avisPartenaire] as $avis) {
                            if ($avis && $avis->statut_publication !== $avis::PUBLICATION_PUBLIE && $avis->statut_publication !== $avis::PUBLICATION_MASQUE) {
                                $avis->statut_publication = $avis::PUBLICATION_PUBLIE;
                                $avis->date_publication = now();
                                $avis->save();
                                $publies++;
                            }
                        }
                    }
                }
            }, 'id_reservation');

        $this->info("{$publies} avis publié(s) selon RG21.");
        return self::SUCCESS;
    }
}

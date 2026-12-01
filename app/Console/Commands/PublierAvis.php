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
        $publies = 0;

        foreach (EvaluationClient::query()->where('statut_publication', EvaluationClient::PUBLICATION_EN_ATTENTE)->get() as $evaluation) {
            $partenaireARepondu = EvaluationPartenaire::query()
                ->where('id_reservation', $evaluation->id_reservation)
                ->exists();
            $reservation = Reservation::query()->find($evaluation->id_reservation);
            $dateLimite = $reservation
                ? \Illuminate\Support\Carbon::parse($reservation->date_fin)->addDays(7)
                : now();

            if ($reservation
                && $reservation->statut === Reservation::STATUT_TERMINEE
                && ($partenaireARepondu || now()->greaterThanOrEqualTo($dateLimite))) {
                $evaluation->statut_publication = EvaluationClient::PUBLICATION_PUBLIE;
                $evaluation->date_publication = now();
                $evaluation->save();
                $publies++;
            }
        }

        foreach (EvaluationPartenaire::query()->where('statut_publication', EvaluationPartenaire::PUBLICATION_EN_ATTENTE)->get() as $evaluation) {
            $clientARepondu = EvaluationClient::query()
                ->where('id_reservation', $evaluation->id_reservation)
                ->exists();
            $reservation = Reservation::query()->find($evaluation->id_reservation);
            $dateLimite = $reservation
                ? \Illuminate\Support\Carbon::parse($reservation->date_fin)->addDays(7)
                : now();

            if ($reservation
                && $reservation->statut === Reservation::STATUT_TERMINEE
                && ($clientARepondu || now()->greaterThanOrEqualTo($dateLimite))) {
                $evaluation->statut_publication = EvaluationPartenaire::PUBLICATION_PUBLIE;
                $evaluation->date_publication = now();
                $evaluation->save();
                $publies++;
            }
        }

        $this->info("$publies avis publié(s).");

        return self::SUCCESS;
    }
}

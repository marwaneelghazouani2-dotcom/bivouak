<?php

namespace App\Console\Commands;

use App\Mail\RappelLocationMail;
use App\Models\Reservation;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

/**
 * Agent spécialisé — Rappels avant le début et la fin de la location (BF-47)
 * Lancer à la main : php artisan agent:rappels
 * Propriétaire : Ilyass
 */
class EnvoyerRappels extends Command
{
    /** Nombre de jours avant la date pour envoyer le rappel */
    private const JOURS_AVANT = 1;

    protected $signature = 'agent:rappels';

    protected $description = 'Rappels avant le début et la fin de la location (BF-47)';

    public function handle(): int
    {
        $cible = now()->addDays(self::JOURS_AVANT)->toDateString();

        $debuts = Reservation::with(['client', 'annonce'])
            ->where('statut', Reservation::STATUT_CONFIRMEE)
            ->where('date_debut', $cible)
            ->get();

        $fins = Reservation::with(['client', 'annonce'])
            ->where('statut', Reservation::STATUT_EN_COURS)
            ->where('date_fin', $cible)
            ->get();

        foreach ($debuts as $r) {
            Mail::to($r->client->email)->send(new RappelLocationMail($r, 'debut'));
        }

        foreach ($fins as $r) {
            Mail::to($r->client->email)->send(new RappelLocationMail($r, 'fin'));
        }

        $this->info("agent:rappels : {$debuts->count()} rappel(s) de début, {$fins->count()} rappel(s) de fin.");

        return self::SUCCESS;
    }
}
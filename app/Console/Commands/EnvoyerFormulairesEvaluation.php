<?php

namespace App\Console\Commands;

use App\Mail\FormulaireEvaluationMail;
use App\Mail\RelanceEvaluationMail;
use App\Models\EvaluationClient;
use App\Models\EvaluationPartenaire;
use App\Models\Reservation;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

/**
 * Agent spécialisé — Formulaires d'évaluation et relances J+2, J+5 (CU15, RG17, RG18)
 * Lancer à la main : php artisan agent:evaluations
 * Propriétaire : Lamiae
 */
class EnvoyerFormulairesEvaluation extends Command
{
    protected $signature = 'agent:evaluations';

    protected $description = 'Envoie les formulaires d\'évaluation et les relances J+2 et J+5 (CU15)';

    public function handle(): int
    {
        $aujourdhui = now();
        $envoyes = 0;
        $relances = 0;

        Reservation::query()
            ->where('statut', Reservation::STATUT_TERMINEE)
            ->with(['client', 'annonce.partenaire'])
            ->whereNotNull('date_fin')
            ->whereNull('date_envoi_formulaires')
            ->chunkById(100, function ($reservations) use (&$envoyes, $aujourdhui) {
                foreach ($reservations as $reservation) {
                    $fin = \Carbon\Carbon::parse($reservation->date_fin)->startOfDay();
                    if (! $aujourdhui->copy()->startOfDay()->gte($fin->copy()->addDays(2))) {
                        continue;
                    }

                    $donnees = [
                        'reservation' => $reservation,
                        'url_client' => route('client.evaluations', ['reservationId' => $reservation->id_reservation], true),
                    ];

                    if ($reservation->client?->email) {
                        Mail::to($reservation->client->email)->send(new FormulaireEvaluationMail($donnees));
                    }

                    if ($reservation->annonce?->partenaire?->email) {
                        $donneesPartenaire = [
                            'reservation' => $reservation,
                            'url_partenaire' => route(
                                'partenaire.fiche-client',
                                ['id' => $reservation->id_client],
                                true
                            ).'#evaluation-'.$reservation->id_reservation,
                        ];
                        Mail::to($reservation->annonce->partenaire->email)->send(new FormulaireEvaluationMail($donneesPartenaire));
                    }

                    $reservation->date_envoi_formulaires = $aujourdhui;
                    $reservation->save();
                    $envoyes++;
                }
            }, 'id_reservation');

        Reservation::query()
            ->where('statut', Reservation::STATUT_TERMINEE)
            ->whereNotNull('date_envoi_formulaires')
            ->with(['client', 'annonce.partenaire'])
            ->chunkById(100, function ($reservations) use (&$relances, $aujourdhui) {
                foreach ($reservations as $reservation) {
                    $fin = \Carbon\Carbon::parse($reservation->date_fin)->startOfDay();
                    if (! $aujourdhui->copy()->startOfDay()->gte($fin->copy()->addDays(5))) {
                        continue;
                    }

                    if (! EvaluationClient::query()->where('id_reservation', $reservation->id_reservation)->exists() && $reservation->client?->email) {
                        Mail::to($reservation->client->email)->send(new RelanceEvaluationMail([
                            'reservation' => $reservation,
                            'url' => route('client.evaluations', ['reservationId' => $reservation->id_reservation], true),
                        ]));
                        $relances++;
                    }

                    if (! EvaluationPartenaire::query()->where('id_reservation', $reservation->id_reservation)->exists() && $reservation->annonce?->partenaire?->email) {
                        Mail::to($reservation->annonce->partenaire->email)->send(new RelanceEvaluationMail([
                            'reservation' => $reservation,
                            'url' => route(
                                'partenaire.fiche-client',
                                ['id' => $reservation->id_client],
                                true
                            ).'#evaluation-'.$reservation->id_reservation,
                        ]));
                        $relances++;
                    }
                }
            }, 'id_reservation');

        $this->info("{$envoyes} formulaire(s) envoyé(s), {$relances} relance(s) envoyée(s).");
        return self::SUCCESS;
    }
}

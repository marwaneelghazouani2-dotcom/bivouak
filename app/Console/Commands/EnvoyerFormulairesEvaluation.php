<?php

namespace App\Console\Commands;

use App\Mail\FormulaireEvaluationMail;
use App\Mail\RelanceEvaluationMail;
use App\Models\EvaluationClient;
use App\Models\EvaluationPartenaire;
use App\Models\Reservation;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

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
        $aujourdhui = now()->startOfDay();
        $envoyes = 0;

        $reservations = Reservation::query()
            ->where('statut', Reservation::STATUT_TERMINEE)
            ->whereDate('date_fin', '<=', $aujourdhui)
            ->get();

        foreach ($reservations as $reservation) {
            $joursDepuisFin = max(0, (int) \Illuminate\Support\Carbon::parse($reservation->date_fin)->diffInDays($aujourdhui));

            $client = DB::table('CLIENT')->where('id_client', $reservation->id_client)->first();
            $annonce = DB::table('ANNONCE')->where('id_annonce', $reservation->id_annonce)->first();
            $partenaire = $annonce ? DB::table('PARTENAIRE')->where('id_partenaire', $annonce->id_partenaire)->first() : null;

            if (! $client) {
                continue;
            }

            if (! $reservation->date_envoi_formulaires) {
                try {
                    Mail::to($client->email)->send(new FormulaireEvaluationMail([
                        'reservation' => $reservation,
                        'destinataire' => $client->nom_complet,
                    ]));
                    $this->journaliser($reservation->id_reservation, $client->email, 'formulaire_evaluation', 'Comment s’est passée votre location ?');
                    $envoyes++;

                    if ($partenaire) {
                        Mail::to($partenaire->email)->send(new FormulaireEvaluationMail([
                            'reservation' => $reservation,
                            'destinataire' => $partenaire->nom_complet,
                            'role' => 'partenaire',
                        ]));
                        $this->journaliser($reservation->id_reservation, $partenaire->email, 'formulaire_evaluation', 'Évaluez votre client');
                        $envoyes++;
                    }

                    $reservation->date_envoi_formulaires = now();
                    $reservation->save();
                } catch (\Throwable $exception) {
                    $this->error('Échec d’envoi initial pour la réservation '.$reservation->id_reservation);
                }
            }

            $evaluationClientExiste = EvaluationClient::query()->where('id_reservation', $reservation->id_reservation)->exists();
            $evaluationPartenaireExiste = EvaluationPartenaire::query()->where('id_reservation', $reservation->id_reservation)->exists();

            if (! $evaluationClientExiste && in_array($joursDepuisFin, [2, 5], true)) {
                $nombreRelancesClient = DB::table('JOURNAL_EMAIL')
                    ->where('id_reservation', $reservation->id_reservation)
                    ->where('type_email', 'relance_evaluation')
                    ->where('destinataire', $client->email)
                    ->count();

                if (($joursDepuisFin === 2 && $nombreRelancesClient === 0) || ($joursDepuisFin === 5 && $nombreRelancesClient < 2)) {
                    try {
                        Mail::to($client->email)->send(new RelanceEvaluationMail([
                            'reservation' => $reservation,
                            'destinataire' => $client->nom_complet,
                            'jours' => $joursDepuisFin,
                        ]));
                        $this->journaliser($reservation->id_reservation, $client->email, 'relance_evaluation', 'Rappel : votre avis est attendu');
                        $envoyes++;
                    } catch (\Throwable $exception) {
                        $this->error('Échec de relance pour la réservation '.$reservation->id_reservation);
                    }
                }
            }

            if ($partenaire && ! $evaluationPartenaireExiste && in_array($joursDepuisFin, [2, 5], true)) {
                $nombreRelancesPartenaire = DB::table('JOURNAL_EMAIL')
                    ->where('id_reservation', $reservation->id_reservation)
                    ->where('type_email', 'relance_evaluation')
                    ->where('destinataire', $partenaire->email)
                    ->count();

                if (($joursDepuisFin === 2 && $nombreRelancesPartenaire === 0) || ($joursDepuisFin === 5 && $nombreRelancesPartenaire < 2)) {
                    try {
                        Mail::to($partenaire->email)->send(new RelanceEvaluationMail([
                            'reservation' => $reservation,
                            'destinataire' => $partenaire->nom_complet,
                            'jours' => $joursDepuisFin,
                            'role' => 'partenaire',
                        ]));
                        $this->journaliser($reservation->id_reservation, $partenaire->email, 'relance_evaluation', 'Rappel partenaire : votre avis est attendu');
                        $envoyes++;
                    } catch (\Throwable $exception) {
                        $this->error('Échec de relance partenaire pour la réservation '.$reservation->id_reservation);
                    }
                }
            }
        }

        $this->info("$envoyes email(s) traité(s).");

        return self::SUCCESS;
    }

    private function journaliser(int $reservationId, string $destinataire, string $type, string $sujet): void
    {
        DB::table('JOURNAL_EMAIL')->insert([
            'id_reservation' => $reservationId,
            'destinataire' => $destinataire,
            'type_email' => $type,
            'sujet' => $sujet,
            'date_envoi' => now(),
            'statut_envoi' => 'envoye',
        ]);
    }
}

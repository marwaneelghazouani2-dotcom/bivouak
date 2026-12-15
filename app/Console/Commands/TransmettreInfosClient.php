<?php

namespace App\Console\Commands;

use App\Mail\InfosClientMail;
use App\Models\JournalEmail;
use App\Models\Reservation;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Agent spécialisé — Envoie au partenaire les coordonnées du client après confirmation (CU14, RG16)
 * Les coordonnées ne partent qu'une fois la réservation confirmée (protection des données, section 9),
 * et une seule fois par réservation : l'agent regarde le journal JOURNAL_EMAIL avant d'envoyer.
 * Lancé toutes les 5 minutes par le planificateur (routes/console.php).
 * Lancer à la main : php artisan agent:infos-client
 * Propriétaire : Marouane
 */
class TransmettreInfosClient extends Command
{
    /** Après 3 échecs pour la même réservation, l'agent arrête de réessayer. */
    private const ESSAIS_MAX = 3;

    protected $signature = 'agent:infos-client';

    protected $description = 'Envoie au partenaire les coordonnées du client après confirmation (CU14, RG16)';

    public function handle(): int
    {
        // Ce que l'agent a déjà fait : réservations déjà envoyées, et nombre d'échecs par réservation
        $journal = JournalEmail::where('type_email', JournalEmail::TYPE_INFOS_CLIENT)
            ->whereNotNull('id_reservation')
            ->get(['id_reservation', 'statut_envoi']);
        $dejaEnvoyees = $journal->where('statut_envoi', JournalEmail::STATUT_ENVOYE)->pluck('id_reservation')->all();
        $echecs = $journal->where('statut_envoi', JournalEmail::STATUT_ECHEC)->countBy('id_reservation');

        // Réservations confirmées (ou déjà commencées) dont la location n'est pas finie
        $reservations = Reservation::with(['client', 'annonce.partenaire'])
            ->whereIn('statut', [Reservation::STATUT_CONFIRMEE, Reservation::STATUT_EN_COURS])
            ->where('date_fin', '>=', now()->toDateString())
            ->whereNotIn('id_reservation', $dejaEnvoyees)
            ->get();

        $envoyes = 0;
        $rates = 0;

        foreach ($reservations as $reservation) {
            $partenaire = $reservation->annonce?->partenaire;

            if (! $partenaire || ! $reservation->client || ($echecs[$reservation->id_reservation] ?? 0) >= self::ESSAIS_MAX) {
                continue;
            }

            $email = new InfosClientMail($reservation);

            try {
                Mail::to($partenaire->email)->send($email);
                $statut = JournalEmail::STATUT_ENVOYE;
                $envoyes++;
            } catch (Throwable $erreur) {
                report($erreur);                     // garde la trace dans storage/logs/laravel.log
                $statut = JournalEmail::STATUT_ECHEC;
                $rates++;
            }

            JournalEmail::create([
                'id_reservation' => $reservation->id_reservation,
                'destinataire'   => $partenaire->email,
                'type_email'     => JournalEmail::TYPE_INFOS_CLIENT,
                'sujet'          => $email->envelope()->subject,
                'statut_envoi'   => $statut,
            ]);
        }

        $this->info("agent:infos-client : {$envoyes} email(s) envoyé(s), {$rates} échec(s).");

        return self::SUCCESS;
    }
}

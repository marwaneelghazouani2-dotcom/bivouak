<?php

namespace App\Console\Commands;

use App\Mail\NotificationAnnonceMail;
use App\Models\Annonce;
use App\Models\Client;
use App\Models\JournalEmail;
use App\Models\Notification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Agent spécialisé — Prévient les clients abonnés des nouvelles annonces (CU17, RG23)
 * Pour chaque client qui a gardé les notifications actives (page « Mes notifications », CU7) :
 *  - une ligne NOTIFICATION par nouvelle annonce (visible sur le site) ;
 *  - un seul email qui regroupe toutes les nouvelles annonces.
 * Une annonce n'est jamais notifiée deux fois au même client (l'agent regarde la table NOTIFICATION).
 * Lancé toutes les 15 minutes par le planificateur (routes/console.php).
 * Lancer à la main : php artisan agent:notifications
 * Propriétaire : Marouane
 */
class NotifierClients extends Command
{
    /** Une annonce est « nouvelle » pendant 24 h après sa publication. */
    private const NOUVELLE_PENDANT_HEURES = 24;

    protected $signature = 'agent:notifications';

    protected $description = 'Prévient les clients abonnés des nouvelles annonces (CU17, RG23)';

    /** Crée une notification de modification pour chaque client abonné. */
    public function notifierAnnonceModifiee(Annonce $annonce): int
    {
        $clients = Client::where('notifications_actives', true)
            ->where('statut_compte', Client::STATUT_ACTIF)
            ->get();

        foreach ($clients as $client) {
            Notification::create([
                'id_client'  => $client->id_client,
                'id_annonce' => $annonce->id_annonce,
                'type'       => Notification::TYPE_ANNONCE_MODIFIEE,
                'contenu'    => 'Annonce modifiée : ' . $annonce->titre . ' à ' . $annonce->ville . ', '
                    . number_format((float) $annonce->prix_jour, 2, ',', ' ') . ' MAD / jour.',
            ]);
        }

        return $clients->count();
    }

    public function handle(): int
    {
        // Annonces visibles publiées récemment. date_creation est remplie par MariaDB :
        // on compare donc avec l'heure de MariaDB (NOW()) pour éviter un décalage de fuseau.
        $annonces = Annonce::where('statut', Annonce::STATUT_ACTIVE)
            ->whereHas('partenaire', fn ($requete) => $requete->where('statut_compte', 'actif'))
            ->whereRaw('date_creation >= NOW() - INTERVAL ' . self::NOUVELLE_PENDANT_HEURES . ' HOUR')
            ->orderBy('date_creation')
            ->get();

        if ($annonces->isEmpty()) {
            $this->info('agent:notifications : aucune nouvelle annonce.');

            return self::SUCCESS;
        }

        // RG23 : seulement les clients qui ont choisi d'être notifiés (et dont le compte n'est pas bloqué)
        $clients = Client::where('notifications_actives', true)
            ->where('statut_compte', Client::STATUT_ACTIF)
            ->get();

        $notifies = 0;
        $rates = 0;

        foreach ($clients as $client) {
            $dejaNotifiees = Notification::where('id_client', $client->id_client)
                ->where('type', Notification::TYPE_NOUVELLE_ANNONCE)
                ->whereIn('id_annonce', $annonces->pluck('id_annonce'))
                ->pluck('id_annonce')
                ->all();

            $nouvelles = $annonces->whereNotIn('id_annonce', $dejaNotifiees)->values();

            if ($nouvelles->isEmpty()) {
                continue;
            }

            foreach ($nouvelles as $annonce) {
                Notification::create([
                    'id_client'  => $client->id_client,
                    'id_annonce' => $annonce->id_annonce,
                    'type'       => Notification::TYPE_NOUVELLE_ANNONCE,
                    'contenu'    => 'Nouvelle annonce : ' . $annonce->titre . ' à ' . $annonce->ville . ', '
                        . number_format((float) $annonce->prix_jour, 2, ',', ' ') . ' MAD / jour.',
                ]);
            }

            $email = new NotificationAnnonceMail($client, $nouvelles);

            try {
                Mail::to($client->email)->send($email);
                $statut = JournalEmail::STATUT_ENVOYE;
                $notifies++;
            } catch (Throwable $erreur) {
                report($erreur);                     // la notification reste visible sur le site
                $statut = JournalEmail::STATUT_ECHEC;
                $rates++;
            }

            JournalEmail::create([
                'id_reservation' => null,
                'destinataire'   => $client->email,
                'type_email'     => JournalEmail::TYPE_NOTIFICATION_ANNONCE,
                'sujet'          => $email->envelope()->subject,
                'statut_envoi'   => $statut,
            ]);
        }

        $this->info("agent:notifications : {$annonces->count()} nouvelle(s) annonce(s), {$notifies} client(s) prévenu(s), {$rates} échec(s).");

        return self::SUCCESS;
    }
}

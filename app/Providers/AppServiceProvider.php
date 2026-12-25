<?php

namespace App\Providers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\Notification;
use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Symfony\Component\Mailer\Bridge\Brevo\Transport\BrevoTransportFactory;
use Symfony\Component\Mailer\Transport\Dsn;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Emails envoyés par l'API HTTPS de Brevo (MAIL_MAILER=brevo), car Railway bloque le SMTP.
        // La clé vient de la variable BREVO_API_KEY (jamais dans le code). — Marouane
        Mail::extend('brevo', function () {
            return (new BrevoTransportFactory())->create(
                new Dsn('brevo+api', 'default', config('services.brevo.key'))
            );
        });

        // Cloche du client : nombre de notifications non lues
        View::composer('partials.cloche-notifications', function ($vue) {
            $vue->with('notificationsNonLues', Notification::where('id_client', Auth::guard('client')->id())
                ->where('lue', false)
                ->count());
        });

        // Cloche du partenaire : demandes de location en attente et conversations avec des messages non lus
        View::composer('partials.cloche-partenaire', function ($vue) {
            $sesAnnonces = fn ($requete) => $requete->where('id_partenaire', Auth::guard('partenaire')->id());
            $nonLus = fn ($requete) => $requete->where('expediteur_type', Message::EXPEDITEUR_CLIENT)->where('lu', false);

            $vue->with([
                'demandesCloche' => Reservation::with(['client', 'annonce'])
                    ->where('statut', Reservation::STATUT_EN_ATTENTE)
                    ->whereHas('annonce', $sesAnnonces)
                    ->orderByDesc('date_demande')
                    ->get(),
                'conversationsCloche' => Conversation::with(['client', 'annonce'])
                    ->whereHas('annonce', $sesAnnonces)
                    ->whereHas('messages', $nonLus)
                    ->withCount(['messages as non_lus' => $nonLus])
                    ->orderByDesc('id_conversation')
                    ->get(),
            ]);
        });
    }
}

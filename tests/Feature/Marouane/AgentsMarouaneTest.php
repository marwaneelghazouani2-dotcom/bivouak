<?php

namespace Tests\Feature\Marouane;

use App\Mail\InfosClientMail;
use App\Mail\NotificationAnnonceMail;
use App\Models\Annonce;
use App\Models\Client;
use App\Models\Notification;
use App\Models\Reservation;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * Tests des agents de Marouane : agent:infos-client (CU14, RG16) et agent:notifications (CU17, RG23).
 * Chaque test crée sa propre annonce (disponible en 2030) : aucun chevauchement avec les données de démo.
 * DatabaseTransactions : tout est annulé à la fin. Mail::fake : aucun vrai email n'est envoyé.
 * Lancer : php artisan test --filter=AgentsMarouane
 * Propriétaire : Marouane
 */
class AgentsMarouaneTest extends TestCase
{
    use DatabaseTransactions;

    private function creerAnnonce(string $titre = 'Réchaud test agent'): Annonce
    {
        return Annonce::create([
            'id_partenaire' => 1, 'id_categorie' => 1, 'titre' => $titre,
            'description' => 'Annonce créée par un test.', 'prix_jour' => 25, 'ville' => 'Ifrane',
            'latitude' => 33.5228, 'longitude' => -5.1106,
            'date_debut_dispo' => '2030-01-01', 'date_fin_dispo' => '2030-12-31',
        ]);
    }

    private function creerReservation(Annonce $annonce, string $statut): Reservation
    {
        return Reservation::create([
            'id_client' => 1, 'id_annonce' => $annonce->id_annonce, 'date_debut' => '2030-03-10',
            'date_fin' => '2030-03-12', 'prix_jour_applique' => 25, 'statut' => $statut,
        ]);
    }

    public function test_rg16_le_partenaire_recoit_les_coordonnees_une_seule_fois(): void
    {
        Mail::fake();
        $reservation = $this->creerReservation($this->creerAnnonce(), Reservation::STATUT_CONFIRMEE);

        $this->artisan('agent:infos-client')->assertSuccessful();
        $this->artisan('agent:infos-client')->assertSuccessful();   // 2e passage : rien de nouveau

        $emails = Mail::sent(InfosClientMail::class, fn ($email) => $email->reservation->id_reservation == $reservation->id_reservation);
        $this->assertCount(1, $emails);
        $this->assertTrue($emails->first()->hasTo('youssef@bivouak.test'));
        $this->assertDatabaseHas('JOURNAL_EMAIL', [
            'id_reservation' => $reservation->id_reservation, 'type_email' => 'infos_client', 'statut_envoi' => 'envoye',
        ]);
    }

    public function test_l_email_contient_le_nom_et_le_telephone_du_client(): void
    {
        $reservation = $this->creerReservation($this->creerAnnonce(), Reservation::STATUT_CONFIRMEE);

        (new InfosClientMail($reservation->fresh()))
            ->assertSeeInHtml('Mehdi Client')
            ->assertSeeInHtml('+212600000001')
            ->assertSeeInHtml('Réchaud test agent');
    }

    public function test_aucune_coordonnee_avant_la_confirmation(): void
    {
        Mail::fake();
        $reservation = $this->creerReservation($this->creerAnnonce(), Reservation::STATUT_EN_ATTENTE);

        $this->artisan('agent:infos-client')->assertSuccessful();

        Mail::assertNotSent(InfosClientMail::class, fn ($email) => $email->reservation->id_reservation == $reservation->id_reservation);
    }

    public function test_rg23_seuls_les_clients_abonnes_sont_notifies_une_seule_fois(): void
    {
        Mail::fake();
        Client::where('id_client', 1)->update(['notifications_actives' => true, 'statut_compte' => 'actif']);
        Client::where('id_client', 2)->update(['notifications_actives' => false]);
        $annonce = $this->creerAnnonce();

        $this->artisan('agent:notifications')->assertSuccessful();
        $this->artisan('agent:notifications')->assertSuccessful();   // 2e passage : pas de doublon

        $this->assertSame(1, Notification::where('id_client', 1)->where('id_annonce', $annonce->id_annonce)->count());
        $this->assertDatabaseMissing('NOTIFICATION', ['id_client' => 2, 'id_annonce' => $annonce->id_annonce]);
        Mail::assertSent(NotificationAnnonceMail::class,
            fn ($email) => $email->hasTo('mehdi@bivouak.test') && $email->annonces->contains('id_annonce', $annonce->id_annonce));
        Mail::assertNotSent(NotificationAnnonceMail::class, fn ($email) => $email->hasTo('sara@bivouak.test'));
    }

    public function test_une_annonce_ancienne_n_est_pas_notifiee(): void
    {
        Mail::fake();
        Client::where('id_client', 1)->update(['notifications_actives' => true, 'statut_compte' => 'actif']);
        $annonce = $this->creerAnnonce('Vieille annonce');
        DB::table('ANNONCE')->where('id_annonce', $annonce->id_annonce)
            ->update(['date_creation' => DB::raw('NOW() - INTERVAL 2 DAY')]);

        $this->artisan('agent:notifications')->assertSuccessful();

        $this->assertDatabaseMissing('NOTIFICATION', ['id_client' => 1, 'id_annonce' => $annonce->id_annonce]);
    }
}

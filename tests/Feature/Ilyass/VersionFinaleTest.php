<?php

namespace Tests\Feature\Ilyass;

use App\Mail\CodeConnexionMail;
use App\Models\Annonce;
use App\Models\Client;
use App\Models\Partenaire;
use App\Models\Reservation;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * Version finale de la partie d'Ilyass : renvoi du code 2FA, comptes bloqués (RG3),
 * annulation avant la location (8.1), page « Mes réservations ».
 * DatabaseTransactions : tout ce que les tests écrivent est annulé à la fin.
 * Lancer : php artisan test --filter=VersionFinale
 * Propriétaire : Ilyass
 */
class VersionFinaleTest extends TestCase
{
    use DatabaseTransactions;

    /** Session « code en attente » pour Mehdi (client 1), avec le code 123456 */
    private function sessionCode(): array
    {
        return ['2fa' => [
            'garde'     => 'client',
            'id'        => 1,
            'code_hash' => Hash::make('123456'),
            'expire'    => now()->addMinutes(10)->timestamp,
            'essais'    => 0,
        ]];
    }

    /** Annonce de test du partenaire 1, disponible depuis 10 jours et jusqu'en 2030 */
    private function creerAnnonce(): Annonce
    {
        return Annonce::create([
            'id_partenaire' => 1, 'id_categorie' => 1, 'titre' => 'Lampe frontale test',
            'description' => 'Annonce créée par un test.', 'prix_jour' => 15, 'ville' => 'Ifrane',
            'latitude' => 33.5228, 'longitude' => -5.1106,
            'date_debut_dispo' => today()->subDays(10)->toDateString(), 'date_fin_dispo' => '2030-12-31',
        ]);
    }

    private function creerReservation(Annonce $annonce, string $debut, string $statut): Reservation
    {
        return Reservation::create([
            'id_client' => 1, 'id_annonce' => $annonce->id_annonce, 'date_debut' => $debut,
            'date_fin' => '2030-01-05', 'prix_jour_applique' => 15, 'statut' => $statut,
        ]);
    }

    // ---------- Connexion en deux étapes (CU3) ----------

    public function test_la_page_du_code_affiche_l_email_masque_et_le_bouton_renvoyer(): void
    {
        $this->withSession($this->sessionCode())
            ->get('/connexion/verification')
            ->assertOk()
            ->assertSee('m•••@bivouak.test')
            ->assertSee('Renvoyer le code');
    }

    public function test_renvoyer_le_code_envoie_un_nouveau_code(): void
    {
        Mail::fake();

        $this->withSession($this->sessionCode())
            ->post('/connexion/verification/renvoyer')
            ->assertRedirect('/connexion/verification');

        Mail::assertSent(CodeConnexionMail::class, fn ($email) => $email->hasTo('mehdi@bivouak.test'));

        // L'ancien code ne marche plus : seul le nouveau est accepté
        $this->post('/connexion/verification', ['code' => '123456'])->assertSessionHasErrors('code');
        $this->assertGuest('client');
    }

    public function test_renvoyer_sans_connexion_en_cours_ramene_a_la_connexion(): void
    {
        $this->post('/connexion/verification/renvoyer')->assertRedirect('/connexion');
    }

    public function test_rg3_compte_bloque_entre_le_mot_de_passe_et_le_code(): void
    {
        Client::where('id_client', 1)->update(['statut_compte' => 'bloque']);

        $this->withSession($this->sessionCode())
            ->post('/connexion/verification', ['code' => '123456'])
            ->assertRedirect('/connexion');

        $this->assertGuest('client');
    }

    // ---------- Compte bloqué pendant qu'il est connecté (RG3) ----------

    public function test_rg3_un_client_bloque_est_deconnecte(): void
    {
        Client::where('id_client', 1)->update(['statut_compte' => 'bloque']);

        $this->actingAs(Client::find(1), 'client')
            ->get('/client/reservations')
            ->assertRedirect('/connexion');

        $this->assertGuest('client');
    }

    public function test_rg3_un_client_bloque_recoit_403_sur_l_api(): void
    {
        Client::where('id_client', 1)->update(['statut_compte' => 'bloque']);

        $this->actingAs(Client::find(1), 'client')
            ->postJson('/api/client/reservations/montant', [])
            ->assertForbidden();
    }

    // ---------- Réservation (CU4) ----------

    public function test_rg3_on_ne_reserve_pas_l_annonce_d_un_partenaire_bloque(): void
    {
        $annonce = $this->creerAnnonce();
        Partenaire::where('id_partenaire', 1)->update(['statut_compte' => 'bloque']);

        $this->actingAs(Client::find(1), 'client')
            ->postJson('/api/client/reservations', [
                'id_annonce' => $annonce->id_annonce,
                'date_debut' => '2029-06-01',
                'date_fin'   => '2029-06-03',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('id_annonce');

        $this->assertDatabaseMissing('RESERVATION', ['id_annonce' => $annonce->id_annonce]);
    }

    public function test_une_reservation_confirmee_s_annule_avant_le_debut(): void
    {
        $reservation = $this->creerReservation($this->creerAnnonce(), '2029-12-30', Reservation::STATUT_CONFIRMEE);

        $this->actingAs(Client::find(1), 'client')
            ->postJson("/api/client/reservations/{$reservation->id_reservation}/annuler")
            ->assertOk();

        $this->assertSame(Reservation::STATUT_ANNULEE, $reservation->fresh()->statut);
    }

    public function test_une_location_commencee_ne_s_annule_plus(): void
    {
        $reservation = $this->creerReservation($this->creerAnnonce(), today()->toDateString(), Reservation::STATUT_CONFIRMEE);

        $this->actingAs(Client::find(1), 'client')
            ->postJson("/api/client/reservations/{$reservation->id_reservation}/annuler")
            ->assertStatus(422)
            ->assertJsonValidationErrors('statut');

        $this->assertSame(Reservation::STATUT_CONFIRMEE, $reservation->fresh()->statut);
    }

    public function test_mes_reservations_renvoie_vers_la_recherche(): void
    {
        $this->actingAs(Client::find(1), 'client')
            ->get('/client/reservations')
            ->assertOk()
            ->assertDontSee('form-resa', false)        // l'ancien formulaire de la bêta a disparu
            ->assertSee('Trouver du matériel');
    }
}

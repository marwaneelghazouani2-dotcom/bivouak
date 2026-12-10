<?php

namespace Tests\Feature\Ilyass;

use App\Models\Client;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/**
 * Tests de sécurité : limite de tentatives de connexion et double réservation (RG9).
 * Lancer : php artisan test --filter=Securite
 * Propriétaire : Ilyass
 */
class SecuriteTest extends TestCase
{
    use DatabaseTransactions;

    public function test_apres_5_essais_rates_la_connexion_est_bloquee_15_minutes(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            $this->post('/connexion', ['email' => 'mehdi@bivouak.test', 'mot_de_passe' => 'mauvais'])
                ->assertSessionHasErrors('email');
        }

        // Même avec le bon mot de passe, il faut attendre
        $this->post('/connexion', ['email' => 'mehdi@bivouak.test', 'mot_de_passe' => 'motdepasse'])
            ->assertSessionHasErrors('email');
        $this->assertStringContainsString('Trop de tentatives', session('errors')->first('email'));
    }

    public function test_un_bon_mot_de_passe_remet_le_compteur_a_zero(): void
    {
        for ($i = 1; $i <= 4; $i++) {
            $this->post('/connexion', ['email' => 'mehdi@bivouak.test', 'mot_de_passe' => 'mauvais']);
        }

        $this->post('/connexion', ['email' => 'mehdi@bivouak.test', 'mot_de_passe' => 'motdepasse'])
            ->assertRedirect('/connexion/verification');
    }

    public function test_rg9_la_meme_periode_ne_peut_pas_etre_reservee_deux_fois(): void
    {
        $demande = ['id_annonce' => 1, 'date_debut' => '2027-01-20', 'date_fin' => '2027-01-22'];

        $this->actingAs(Client::find(1), 'client')
            ->postJson('/api/client/reservations', $demande)
            ->assertCreated();

        $this->actingAs(Client::find(2), 'client')
            ->postJson('/api/client/reservations', $demande)
            ->assertStatus(422);
    }
}
<?php

namespace Tests\Feature\Lamiae;

use App\Models\Administrateur;
use App\Models\Categorie;
use App\Models\Client;
use App\Models\EvaluationClient;
use App\Models\Reservation;
use Tests\TestCase;

/**
 * Tests de Lamiae. Lancer : php artisan test --filter=Lamiae
 * Propriétaire : Lamiae
 */
class AccesAdminTest extends TestCase
{
    public function test_un_visiteur_est_renvoye_vers_la_connexion(): void
    {
        $this->get('/admin')->assertRedirect('/connexion');
    }

    public function test_un_administrateur_peut_ajouter_une_categorie(): void
    {
        $administrateur = Administrateur::query()->first();

        if (! $administrateur) {
            $this->markTestSkipped('La base de démonstration ne contient pas d’administrateur.');
        }

        $libelle = 'Test Lamiae '.uniqid();

        $this->actingAs($administrateur, 'admin')
            ->postJson('/api/admin/categories', [
                'libelle' => $libelle,
                'description' => 'Catégorie créée par le test.',
            ])
            ->assertCreated()
            ->assertJson(['ok' => true]);

        $this->assertDatabaseHas('CATEGORIE', ['libelle' => $libelle]);

        Categorie::query()->where('libelle', $libelle)->delete();
    }

    public function test_le_client_ne_peut_pas_evaluer_la_reservation_d_un_autre_client(): void
    {
        $client = Client::query()->first();
        $reservation = Reservation::query()->first();

        if (! $client || ! $reservation) {
            $this->markTestSkipped('La base de démonstration ne contient pas de client ou de réservation.');
        }

        if ((int) $reservation->id_client === (int) $client->id_client) {
            $this->markTestSkipped('La réservation appartient déjà au client testé.');
        }

        $this->actingAs($client, 'client')
            ->postJson('/api/client/evaluations', [
                'id_reservation' => $reservation->id_reservation,
                'note_objet' => 5,
                'note_partenaire' => 5,
                'commentaire' => 'Test sécurité.',
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('EVALUATION_CLIENT', [
            'id_reservation' => $reservation->id_reservation,
        ]);
    }

    public function test_la_validation_refuse_une_note_hors_de_la_fourchette(): void
    {
        $client = Client::query()->first();

        if (! $client) {
            $this->markTestSkipped('La base de démonstration ne contient pas de client.');
        }

        $this->actingAs($client, 'client')
            ->postJson('/api/client/evaluations', [
                'id_reservation' => 999999,
                'note_objet' => 9,
                'note_partenaire' => 1,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['note_objet']);
    }
}

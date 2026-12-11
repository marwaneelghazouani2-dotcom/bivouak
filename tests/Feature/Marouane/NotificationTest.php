<?php

namespace Tests\Feature\Marouane;

use App\Models\Client;
use App\Models\Notification;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/**
 * Tests des notifications du client (CU7, BF-13, RG23).
 * DatabaseTransactions : tout ce que les tests écrivent est annulé à la fin.
 * Lancer : php artisan test --filter=Marouane
 * Propriétaire : Marouane
 */
class NotificationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_un_visiteur_non_connecte_est_refuse(): void
    {
        $this->postJson('/api/client/notifications', ['actives' => false])->assertUnauthorized();
    }

    public function test_rg23_le_client_coupe_puis_reactive_ses_notifications(): void
    {
        $client = Client::find(1);

        $this->actingAs($client, 'client')
            ->postJson('/api/client/notifications', ['actives' => false])
            ->assertOk()
            ->assertJsonPath('actives', false);
        $this->assertDatabaseHas('CLIENT', ['id_client' => 1, 'notifications_actives' => 0]);

        $this->actingAs($client, 'client')
            ->postJson('/api/client/notifications', ['actives' => true])
            ->assertOk()
            ->assertJsonPath('actives', true);
        $this->assertDatabaseHas('CLIENT', ['id_client' => 1, 'notifications_actives' => 1]);
    }

    public function test_une_valeur_invalide_est_refusee(): void
    {
        $this->actingAs(Client::find(1), 'client')
            ->postJson('/api/client/notifications', ['actives' => 'peut-etre'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('actives');
    }

    public function test_le_client_voit_seulement_ses_notifications(): void
    {
        Notification::create(['id_client' => 1, 'id_annonce' => 1, 'type' => Notification::TYPE_NOUVELLE_ANNONCE,
            'contenu' => 'Nouvelle annonce pour Mehdi']);
        Notification::create(['id_client' => 2, 'id_annonce' => 1, 'type' => Notification::TYPE_NOUVELLE_ANNONCE,
            'contenu' => 'Notification de Sara']);

        $this->actingAs(Client::find(1), 'client')
            ->get('/client/notifications')
            ->assertOk()
            ->assertSee('Nouvelle annonce pour Mehdi')
            ->assertDontSee('Notification de Sara');
    }

    public function test_ouvrir_la_page_marque_les_notifications_comme_lues(): void
    {
        Notification::create(['id_client' => 1, 'id_annonce' => 1, 'type' => Notification::TYPE_ANNONCE_MODIFIEE,
            'contenu' => "L'annonce a été modifiée", 'lue' => false]);

        $this->actingAs(Client::find(1), 'client')
            ->get('/client/notifications')
            ->assertOk()
            ->assertSee('Nouveau');

        $this->assertDatabaseMissing('NOTIFICATION', ['id_client' => 1, 'lue' => 0]);
    }
}
<?php

namespace Tests\Feature\Marouane;

use App\Models\Client;
use App\Models\Message;
use App\Models\Partenaire;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/**
 * Tests de la messagerie (CU5, RG15). Utilise les données de démonstration :
 * conversation 1 entre le client 1 et le partenaire 1.
 * DatabaseTransactions : tout ce que les tests écrivent est annulé à la fin.
 * Lancer : php artisan test --filter=Marouane
 * Propriétaire : Marouane
 */
class MessagerieTest extends TestCase
{
    use DatabaseTransactions;

    public function test_un_visiteur_non_connecte_est_refuse(): void
    {
        $this->getJson('/api/client/conversations/1/messages')->assertUnauthorized();
    }

    public function test_le_client_voit_les_messages_de_sa_conversation(): void
    {
        $this->actingAs(Client::find(1), 'client')
            ->getJson('/api/client/conversations/1/messages')
            ->assertOk()
            ->assertJsonPath('moi', 'CLIENT')
            ->assertJsonPath('messages.0.num_message', 1);   // au moins les messages de démonstration
    }

    public function test_une_conversation_qui_n_est_pas_a_lui_renvoie_404(): void
    {
        $this->actingAs(Client::find(1), 'client')
            ->getJson('/api/client/conversations/999/messages')
            ->assertNotFound();
    }

    public function test_le_client_envoie_un_message(): void
    {
        $suivant = Message::where('id_conversation', 1)->max('num_message') + 1;

        $this->actingAs(Client::find(1), 'client')
            ->postJson('/api/client/conversations/1/messages', ['contenu' => 'Je passe la récupérer à 10h.'])
            ->assertCreated()
            ->assertJsonPath('num_message', $suivant);

        $this->assertDatabaseHas('MESSAGE', ['id_conversation' => 1, 'num_message' => $suivant, 'expediteur_type' => 'CLIENT']);
    }

    public function test_rg15_un_email_ou_un_telephone_est_refuse(): void
    {
        $client = Client::find(1);
        $this->actingAs($client, 'client')
            ->postJson('/api/client/conversations/1/messages', ['contenu' => 'Écris-moi : mehdi@gmail.com'])
            ->assertStatus(422)->assertJsonValidationErrors('contenu');
        $this->actingAs($client, 'client')
            ->postJson('/api/client/conversations/1/messages', ['contenu' => 'Appelle le 06 12 34 56 78'])
            ->assertStatus(422);
    }

    public function test_rg15_une_date_ou_un_prix_reste_accepte(): void
    {
        $this->assertFalse(Message::contientCoordonnees('Du 2026-12-12 au 2026-12-15 pour 240 DH'));
        $this->assertTrue(Message::contientCoordonnees('+212 6 12 34 56 78'));
    }

    public function test_le_partenaire_voit_et_repond(): void
    {
        $this->actingAs(Partenaire::find(1), 'partenaire')
            ->getJson('/api/partenaire/conversations/1/messages')
            ->assertOk()
            ->assertJsonPath('moi', 'PARTENAIRE');

        $this->actingAs(Partenaire::find(1), 'partenaire')
            ->postJson('/api/partenaire/conversations/1/messages', ['contenu' => "D'accord, à samedi !"])
            ->assertCreated();
    }

    public function test_le_client_demarre_une_conversation_depuis_une_annonce(): void
    {
        $this->actingAs(Client::find(1), 'client')
            ->postJson('/api/client/conversations', ['id_annonce' => 2])
            ->assertSuccessful()
            ->assertJsonStructure(['id_conversation', 'url']);
    }

    public function test_les_pages_messagerie_s_affichent(): void
    {
        $this->actingAs(Client::find(1), 'client')->get('/client/messages')->assertOk()->assertSee('Tente 4 places');
        $this->actingAs(Partenaire::find(1), 'partenaire')->get('/partenaire/messages')->assertOk()->assertSee('Mehdi_L');
    }
}

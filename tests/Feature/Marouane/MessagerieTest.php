<?php

namespace Tests\Feature\Marouane;

use App\Models\Annonce;
use App\Models\Client;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Partenaire;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/**
 * Tests de la messagerie (CU5, RG15). Crée une conversation isolée pour chaque test.
 * DatabaseTransactions : tout ce que les tests écrivent est annulé à la fin.
 * Lancer : php artisan test --filter=Marouane
 * Propriétaire : Marouane
 */
class MessagerieTest extends TestCase
{
    use DatabaseTransactions;

    private Conversation $conversation;

    protected function setUp(): void
    {
        parent::setUp();

        $this->conversation = Conversation::firstOrCreate([
            'id_client' => 1,
            'id_annonce' => 1,
        ]);

        Message::where('id_conversation', $this->conversation->id_conversation)->delete();
    }

    private function urlMessages(string $espace): string
    {
        return "/api/{$espace}/conversations/{$this->conversation->id_conversation}/messages";
    }

    public function test_un_visiteur_non_connecte_est_refuse(): void
    {
        $this->getJson('/api/client/conversations/1/messages')->assertUnauthorized();
    }

    public function test_le_client_voit_les_messages_de_sa_conversation(): void
    {
        $this->actingAs(Client::find(1), 'client')
            ->getJson($this->urlMessages('client'))
            ->assertOk()
            ->assertJsonPath('moi', 'CLIENT')
            ->assertJsonPath('messages', []);
    }

    public function test_une_conversation_qui_n_est_pas_a_lui_renvoie_404(): void
    {
        $this->actingAs(Client::find(1), 'client')
            ->getJson('/api/client/conversations/999/messages')
            ->assertNotFound();
    }

    public function test_le_client_envoie_un_message(): void
    {
        $suivant = Message::where('id_conversation', $this->conversation->id_conversation)->max('num_message') + 1;

        $this->actingAs(Client::find(1), 'client')
            ->postJson($this->urlMessages('client'), ['contenu' => 'Je passe la récupérer à 10h.'])
            ->assertCreated()
            ->assertJsonPath('num_message', $suivant);

        $this->assertDatabaseHas('MESSAGE', [
            'id_conversation' => $this->conversation->id_conversation,
            'num_message' => $suivant,
            'expediteur_type' => 'CLIENT',
        ]);
    }

    public function test_rg15_un_email_ou_un_telephone_est_refuse(): void
    {
        $client = Client::find(1);
        $response = $this->actingAs($client, 'client')
            ->postJson($this->urlMessages('client'), ['contenu' => 'Écris-moi : mehdi@gmail.com'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('contenu');
        $this->assertStringNotContainsString('RG', $response->json('errors.contenu.0'));

        $this->actingAs($client, 'client')
            ->postJson($this->urlMessages('client'), ['contenu' => 'Appelle le 06 12 34 56 78'])
            ->assertStatus(422);
    }

    public function test_rg15_une_date_ou_un_prix_reste_accepte(): void
    {
        $this->assertFalse(Message::contientCoordonnees('Du 2026-12-12 au 2026-12-15 pour 240 DH'));
        $this->assertTrue(Message::contientCoordonnees('+212 6 12 34 56 78'));
    }

    public function test_rg15_les_messages_deguises_sont_refuses(): void
    {
        $this->assertTrue(Message::contientCoordonnees('mehdi [at] gmail [dot] com'));
        $this->assertTrue(Message::contientCoordonnees('m e h d i @ g m a i l . c o m'));
        $this->assertTrue(Message::contientCoordonnees('zero six un deux trois quatre cinq six sept'));
        $this->assertTrue(Message::contientCoordonnees('06  12 34 56 78'));
        $this->assertTrue(Message::contientCoordonnees('٠٦١٢٣٤٥٦٧٨'));
        $this->assertTrue(Message::contientCoordonnees('écris-moi sur wa.me/212612345678'));
        $this->assertTrue(Message::contientCoordonnees('ajoute moi sur insta'));
        // Les phrases normales restent acceptées
        $this->assertFalse(Message::contientCoordonnees('Je prends un sac et deux tentes pour six personnes'));
        $this->assertFalse(Message::contientCoordonnees('Disponible du 12/12/2026 au 15/12/2026 ?'));
    }

    public function test_rg15_un_numero_decoupe_en_plusieurs_messages_est_refuse(): void
    {
        $client = Client::find(1);
        $this->actingAs($client, 'client')
            ->postJson($this->urlMessages('client'), ['contenu' => '06 12'])
            ->assertCreated();                                   // seul, ce n'est pas un numéro
        $this->actingAs($client, 'client')
            ->postJson($this->urlMessages('client'), ['contenu' => '34 56 78'])
            ->assertStatus(422);                                 // avec le précédent : 10 chiffres
    }

    public function test_apres_3_tentatives_l_envoi_est_suspendu(): void
    {
        $client = Client::find(1);
        for ($i = 1; $i <= 3; $i++) {
            $this->actingAs($client, 'client')
                ->postJson($this->urlMessages('client'), ['contenu' => 'mehdi [at] gmail [dot] com'])
                ->assertStatus(422);
        }
        $this->actingAs($client, 'client')
            ->postJson($this->urlMessages('client'), ['contenu' => 'Bonjour'])
            ->assertForbidden();
    }

    public function test_un_compte_bloque_ne_peut_plus_ecrire(): void
    {
        $client = Client::find(1);
        $client->statut_compte = Client::STATUT_BLOQUE;
        $client->save();

        $this->actingAs($client, 'client')
            ->postJson($this->urlMessages('client'), ['contenu' => 'Bonjour'])
            ->assertForbidden()
            ->assertJsonPath('erreur', 'Votre compte est bloqué.');
    }

    public function test_on_ne_peut_plus_ecrire_sur_une_annonce_archivee(): void
    {
        Annonce::where('id_annonce', 1)->update(['statut' => Annonce::STATUT_ARCHIVEE]);

        $this->actingAs(Client::find(1), 'client')
            ->postJson($this->urlMessages('client'), ['contenu' => 'Bonjour'])
            ->assertForbidden();
    }

    public function test_plus_de_10_messages_par_minute_est_refuse(): void
    {
        $client = Client::find(1);
        for ($i = 1; $i <= 10; $i++) {
            $this->actingAs($client, 'client')
                ->postJson($this->urlMessages('client'), ['contenu' => "Message $i"])
                ->assertCreated();
        }
        $this->actingAs($client, 'client')
            ->postJson($this->urlMessages('client'), ['contenu' => 'Message 11'])
            ->assertStatus(429);
    }

    public function test_le_partenaire_voit_et_repond(): void
    {
        $this->actingAs(Partenaire::find(1), 'partenaire')
            ->getJson($this->urlMessages('partenaire'))
            ->assertOk()
            ->assertJsonPath('moi', 'PARTENAIRE');

        $this->actingAs(Partenaire::find(1), 'partenaire')
            ->postJson($this->urlMessages('partenaire'), ['contenu' => "D'accord, à samedi !"])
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
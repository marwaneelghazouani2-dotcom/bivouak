<?php

namespace Tests\Feature\Ilyass;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/**
 * Tests de l'assistant Bivouak (chatbot à règles). Utilise les annonces de démonstration
 * (tente 4 places à Marrakech, 80 MAD par jour).
 * Lancer : php artisan test --filter=Assistant
 * Propriétaire : Ilyass
 */
class AssistantTest extends TestCase
{
    use DatabaseTransactions;

    public function test_la_page_affiche_la_premiere_question(): void
    {
        $this->get('/assistant')
            ->assertOk()
            ->assertSee('Quelle activité prévoyez-vous ?');
    }

    public function test_une_phrase_complete_donne_directement_la_conclusion(): void
    {
        $this->postJson('/api/assistant', ['message' => 'Camping à Marrakech du 20 au 23 décembre pour 4 personnes, 100 MAD'])
            ->assertOk()
            ->assertJsonPath('termine', true)
            ->assertJsonPath('filtres.ville', 'Marrakech')
            ->assertJsonPath('filtres.prix_max', 100);
    }

    public function test_il_manque_une_information_l_assistant_la_demande(): void
    {
        $this->postJson('/api/assistant', ['message' => 'Camping'])
            ->assertOk()
            ->assertJsonPath('termine', false)
            ->assertJsonPath('message', 'Dans quelle ville ?');
    }

    public function test_peu_importe_pour_le_budget_termine_sans_prix_max(): void
    {
        $this->withSession(['assistant' => [
                'activite' => 'Camping', 'ville' => 'Marrakech',
                'date_debut' => '2027-01-10', 'date_fin' => '2027-01-12',
                'personnes' => 2, 'attendu' => 'budget',
            ]])
            ->postJson('/api/assistant', ['message' => 'Peu importe'])
            ->assertOk()
            ->assertJsonPath('termine', true)
            ->assertJsonMissingPath('filtres.prix_max');
    }

    public function test_question_frequente_puis_reprise_de_la_recherche(): void
    {
        $reponse = $this->postJson('/api/assistant', ['message' => 'Comment annuler une réservation ?'])
            ->assertOk()
            ->assertJsonPath('termine', false)
            ->json('message');

        $this->assertStringContainsString('Mes réservations', $reponse);
        $this->assertStringContainsString('Quelle activité prévoyez-vous ?', $reponse);   // il reprend la recherche
    }

    public function test_question_sur_le_code_de_connexion(): void
    {
        $reponse = $this->postJson('/api/assistant', ['message' => "Je n'ai pas reçu le code"])
            ->assertOk()
            ->json('message');

        $this->assertStringContainsString('Renvoyer le code', $reponse);
    }

    public function test_un_message_trop_long_est_refuse(): void
    {
        $this->postJson('/api/assistant', ['message' => str_repeat('a', 301)])
            ->assertStatus(422);
    }
}

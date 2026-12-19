<?php

namespace Tests\Feature\Ilyass;

use App\Models\Client;
use Tests\TestCase;

class InscriptionTest extends TestCase
{
    public function test_le_formulaire_inscription_permet_afficher_et_masquer_les_mots_de_passe(): void
    {
        $this->get('/inscription')
            ->assertOk()
            ->assertSee('data-password-toggle', false)
            ->assertSee('aria-controls="mot-de-passe-inscription"', false)
            ->assertSee('aria-controls="confirmation-mot-de-passe-inscription"', false);
    }

    public function test_inscription_valide_cree_un_client(): void
    {
        $email = 'test_' . uniqid() . '@bivouak.test';

        $reponse = $this->post('/inscription', [
            'surnom' => 'u' . substr(uniqid(), -8),
            'nom_complet' => 'Test Utilisateur',
            'email' => $email,
            'mot_de_passe' => 'motdepasse',
            'mot_de_passe_confirmation' => 'motdepasse',
        ]);

        $reponse->assertSessionHasNoErrors();
        $reponse->assertRedirect('/connexion');
        $this->assertDatabaseHas('CLIENT', ['email' => $email]);

        Client::where('email', $email)->delete();
    }
}
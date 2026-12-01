<?php

namespace Tests\Feature\Ilyass;

use App\Models\Client;
use Tests\TestCase;

class InscriptionTest extends TestCase
{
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
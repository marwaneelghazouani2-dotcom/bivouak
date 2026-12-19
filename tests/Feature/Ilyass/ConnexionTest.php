<?php

namespace Tests\Feature\Ilyass;

use App\Models\Client;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ConnexionTest extends TestCase
{
    private function sessionCode(string $code): array
    {
        return ['2fa' => [
            'garde'     => 'client',
            'id'        => Client::where('email', 'mehdi@bivouak.test')->value('id_client'),
            'code_hash' => Hash::make($code),
            'expire'    => now()->addMinutes(10)->timestamp,
            'essais'    => 0,
        ]];
    }

    public function test_la_page_de_connexion_s_affiche(): void
    {
        $this->get('/connexion')
            ->assertOk()
            ->assertSee('class="password-toggle"', false)
            ->assertSee('aria-controls="mot-de-passe"', false);
    }

    public function test_bon_mot_de_passe_envoie_vers_la_verification(): void
    {
        $this->post('/connexion', [
            'email' => 'mehdi@bivouak.test',
            'mot_de_passe' => 'motdepasse',
        ])->assertRedirect('/connexion/verification');

        $this->assertGuest('client');
    }

    public function test_connexion_refuse_un_mauvais_mot_de_passe(): void
    {
        $this->post('/connexion', [
            'email' => 'mehdi@bivouak.test',
            'mot_de_passe' => 'mauvais',
        ])->assertSessionHasErrors('email');

        $this->assertGuest('client');
    }

    public function test_bon_code_connecte_le_client(): void
    {
        $this->withSession($this->sessionCode('123456'))
            ->post('/connexion/verification', ['code' => '123456'])
            ->assertRedirect('/client');   // le client arrive sur son tableau de bord

        $this->assertAuthenticated('client');
    }

    public function test_mauvais_code_ne_connecte_pas(): void
    {
        $this->withSession($this->sessionCode('123456'))
            ->post('/connexion/verification', ['code' => '000000'])
            ->assertSessionHasErrors('code');

        $this->assertGuest('client');
    }
}
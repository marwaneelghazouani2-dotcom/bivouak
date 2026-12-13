<?php

namespace Tests\Feature\Ilyass;

use App\Models\Administrateur;
use App\Models\Partenaire;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ConnexionComptesTest extends TestCase
{
    public function test_le_partenaire_recoit_un_code(): void
    {
        $this->post('/connexion', [
            'email' => 'youssef@bivouak.test',
            'mot_de_passe' => 'motdepasse',
        ])->assertRedirect('/connexion/verification');

        $this->assertGuest('partenaire');
    }

    public function test_l_admin_recoit_un_code(): void
    {
        $this->post('/connexion', [
            'email' => 'admin@bivouak.test',
            'mot_de_passe' => 'motdepasse',
        ])->assertRedirect('/connexion/verification');

        $this->assertGuest('admin');
    }

    public function test_un_email_inconnu_est_refuse(): void
    {
        $this->post('/connexion', [
            'email' => 'inconnu@bivouak.test',
            'mot_de_passe' => 'motdepasse',
        ])->assertSessionHasErrors('email');
    }

    public function test_bon_code_connecte_le_partenaire(): void
    {
        $partenaire = Partenaire::where('email', 'youssef@bivouak.test')->first();

        $this->withSession(['2fa' => [
            'garde'     => 'partenaire',
            'id'        => $partenaire->getKey(),
            'code_hash' => Hash::make('123456'),
            'expire'    => now()->addMinutes(10)->timestamp,
            'essais'    => 0,
        ]])->post('/connexion/verification', ['code' => '123456'])
            ->assertRedirect('/partenaire');   // le partenaire arrive sur son tableau de bord

        $this->assertAuthenticated('partenaire');
    }

    public function test_bon_code_connecte_l_admin(): void
    {
        $admin = Administrateur::where('email', 'admin@bivouak.test')->first();

        $this->withSession(['2fa' => [
            'garde'     => 'admin',
            'id'        => $admin->getKey(),
            'code_hash' => Hash::make('123456'),
            'expire'    => now()->addMinutes(10)->timestamp,
            'essais'    => 0,
        ]])->post('/connexion/verification', ['code' => '123456'])
            ->assertRedirect('/admin');   // l'administrateur arrive sur son tableau de bord

        $this->assertAuthenticated('admin');
    }
}
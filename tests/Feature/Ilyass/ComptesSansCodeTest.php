<?php

namespace Tests\Feature\Ilyass;

use Tests\TestCase;

/**
 * Comptes de test sans code par email (variable DEUX_FACTEURS_EXEMPTES)
 * Propriétaire : Ilyass
 */
class ComptesSansCodeTest extends TestCase
{
    public function test_un_compte_exempte_se_connecte_sans_code(): void
    {
        config(['services.deux_facteurs.exemptes' => ['mehdi@bivouak.test']]);

        $this->post('/connexion', [
            'email' => 'Mehdi@bivouak.test',
            'mot_de_passe' => 'motdepasse',
        ])->assertRedirect('/client');

        $this->assertAuthenticated('client');
    }

    public function test_un_compte_exempte_avec_un_mauvais_mot_de_passe_est_refuse(): void
    {
        config(['services.deux_facteurs.exemptes' => ['mehdi@bivouak.test']]);

        $this->post('/connexion', [
            'email' => 'mehdi@bivouak.test',
            'mot_de_passe' => 'mauvais',
        ])->assertSessionHasErrors('email');

        $this->assertGuest('client');
    }

    public function test_les_autres_comptes_recoivent_toujours_un_code(): void
    {
        config(['services.deux_facteurs.exemptes' => ['mehdi@bivouak.test']]);

        $this->post('/connexion', [
            'email' => 'youssef@bivouak.test',
            'mot_de_passe' => 'motdepasse',
        ])->assertRedirect('/connexion/verification');

        $this->assertGuest('partenaire');
    }
}

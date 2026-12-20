<?php

namespace Tests\Feature\Ilyass;

use App\Models\Client;
use App\Models\Partenaire;
use Tests\TestCase;

class InscriptionTest extends TestCase
{
    public function test_le_formulaire_inscription_permet_afficher_et_masquer_les_mots_de_passe(): void
    {
        $this->get('/inscription')
            ->assertOk()
            ->assertSee('value="client"', false)
            ->assertSee('value="partenaire"', false)
            ->assertSee('data-password-toggle', false)
            ->assertSee('aria-controls="mot-de-passe-inscription"', false)
            ->assertSee('aria-controls="confirmation-mot-de-passe-inscription"', false);
    }

    public function test_l_ancienne_page_partenaire_ouvre_le_formulaire_unique_avec_le_role_selectionne(): void
    {
        $this->get('/inscription/partenaire')
            ->assertRedirect(route('inscription', ['type' => 'partenaire']));

        $this->get(route('inscription', ['type' => 'partenaire']))
            ->assertOk()
            ->assertSee('value="partenaire" checked', false);
    }

    public function test_inscription_valide_cree_un_client(): void
    {
        $email = 'test_' . uniqid() . '@bivouak.test';

        $reponse = $this->post('/inscription', [
            'type' => 'client',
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

    public function test_inscription_partenaire_cree_un_compte_partenaire(): void
    {
        $email = 'partenaire_' . uniqid() . '@bivouak.test';

        $reponse = $this->post('/inscription', [
            'type' => 'partenaire',
            'surnom' => 'p' . substr(uniqid(), -8),
            'nom_complet' => 'Test Partenaire',
            'email' => $email,
            'mot_de_passe' => 'motdepasse',
            'mot_de_passe_confirmation' => 'motdepasse',
        ]);

        $reponse->assertSessionHasNoErrors();
        $reponse->assertRedirect('/connexion');
        $this->assertDatabaseHas('PARTENAIRE', ['email' => $email]);

        Partenaire::where('email', $email)->delete();
    }
}
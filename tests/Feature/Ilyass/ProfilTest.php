<?php

namespace Tests\Feature\Ilyass;

use App\Models\Client;
use App\Models\Partenaire;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ProfilTest extends TestCase
{
    use DatabaseTransactions;

    public function test_un_client_peut_modifier_son_profil(): void
    {
        $client = Client::query()->first();

        if (! $client) {
            $this->markTestSkipped('La base doit contenir un client.');
        }

        $this->actingAs($client, 'client')
            ->get(route('client.profil'))
            ->assertOk()
            ->assertSee('Enregistrer les modifications');

        $this->put(route('client.profil.mettre-a-jour'), [
            'surnom' => $client->surnom,
            'nom_complet' => 'Profil client modifié',
            'email' => $client->email,
            'telephone' => '+212611111111',
            'adresse' => 'Adresse client mise à jour',
        ])
            ->assertRedirect(route('client.profil'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('CLIENT', [
            'id_client' => $client->id_client,
            'nom_complet' => 'Profil client modifié',
            'telephone' => '+212611111111',
            'adresse' => 'Adresse client mise à jour',
        ]);
    }

    public function test_un_partenaire_peut_modifier_son_profil(): void
    {
        $partenaire = Partenaire::query()->first();

        if (! $partenaire) {
            $this->markTestSkipped('La base doit contenir un partenaire.');
        }

        $this->actingAs($partenaire, 'partenaire')
            ->get(route('partenaire.profil'))
            ->assertOk()
            ->assertSee('Enregistrer les modifications');

        $this->put(route('partenaire.profil.mettre-a-jour'), [
            'surnom' => $partenaire->surnom,
            'nom_complet' => 'Profil partenaire modifié',
            'email' => $partenaire->email,
            'telephone' => '+212622222222',
            'adresse' => 'Adresse partenaire mise à jour',
        ])
            ->assertRedirect(route('partenaire.profil'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('PARTENAIRE', [
            'id_partenaire' => $partenaire->id_partenaire,
            'nom_complet' => 'Profil partenaire modifié',
            'telephone' => '+212622222222',
            'adresse' => 'Adresse partenaire mise à jour',
        ]);
    }
}

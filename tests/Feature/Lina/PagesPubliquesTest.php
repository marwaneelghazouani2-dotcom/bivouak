<?php

namespace Tests\Feature\Lina;

use Tests\TestCase;

/**
 * Tests de Lina. Lancer : php artisan test --filter=Lina
 * Propriétaire : Lina
 */
class PagesPubliquesTest extends TestCase
{
    public function test_l_accueil_et_la_recherche_s_affichent(): void
    {
        $this->get('/')->assertOk();
        $this->get('/recherche')->assertOk();
    }

    public function test_l_api_renvoie_du_json_sans_adresse_exacte(): void
    {
        $reponse = $this->getJson('/api/annonces');

        $reponse->assertOk()
                ->assertJsonStructure(['ok', 'annonces', 'page', 'derniere_page', 'total'])
                ->assertJsonMissing(['adresse_exacte']);
    }

    public function test_un_prix_invalide_est_refuse(): void
    {
        $this->getJson('/api/annonces?prix_max=abc')->assertStatus(422);
        $this->getJson('/api/annonces?prix_min=100&prix_max=50')->assertStatus(422);
    }

    public function test_une_date_de_debut_seule_est_refusee(): void
    {
        $this->getJson('/api/annonces?date_debut=2026-12-10')->assertStatus(422);
    }
}
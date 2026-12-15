<?php

namespace Tests\Feature\Taha;

use Tests\TestCase;

/**
 * Tests de Taha. Lancer : php artisan test --filter=Taha
 * Propriétaire : Taha
 */
class AccesPartenaireTest extends TestCase
{
    public function test_un_visiteur_ne_voit_pas_les_annonces_du_partenaire(): void
    {
        $this->get('/partenaire/annonces')->assertRedirect('/connexion');
    }

    public function test_un_visiteur_ne_voit_pas_le_formulaire_de_depot(): void
    {
        $this->get('/partenaire/annonces/creer')->assertRedirect('/connexion');
    }

    public function test_un_visiteur_ne_peut_pas_deposer_une_annonce(): void
    {
        $this->post('/partenaire/annonces', ['titre' => 'Test'])->assertRedirect('/connexion');
    }

    public function test_un_visiteur_n_a_pas_acces_au_prix_conseille(): void
    {
        $this->get('/api/partenaire/prix-conseille?id_categorie=1')->assertUnauthorized();
    }
}
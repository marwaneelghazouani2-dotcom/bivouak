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
}

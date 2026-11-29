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
}

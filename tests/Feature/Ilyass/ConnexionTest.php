<?php

namespace Tests\Feature\Ilyass;

use Tests\TestCase;

/**
 * Tests de Ilyass. Lancer : php artisan test --filter=Ilyass
 * Propriétaire : Ilyass
 */
class ConnexionTest extends TestCase
{
    public function test_la_page_de_connexion_s_affiche(): void
    {
        $this->get('/connexion')->assertOk();
    }
}

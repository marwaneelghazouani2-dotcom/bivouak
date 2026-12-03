<?php

namespace Tests\Feature\Lamiae;

use Tests\TestCase;

/**
 * Tests de Lamiae. Lancer : php artisan test --filter=Lamiae
 * Propriétaire : Lamiae
 */
class AccesAdminTest extends TestCase
{
    public function test_un_visiteur_est_renvoye_vers_la_connexion(): void
    {
        $this->get('/admin')->assertRedirect('/connexion');
    }
}

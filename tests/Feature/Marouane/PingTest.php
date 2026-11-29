<?php

namespace Tests\Feature\Marouane;

use Tests\TestCase;

/**
 * Tests de Marouane. Lancer : php artisan test --filter=Marouane
 * Propriétaire : Marouane
 */
class PingTest extends TestCase
{
    public function test_l_api_ping_repond_en_json(): void
    {
        $this->getJson('/api/ping')->assertOk()->assertJson(['ok' => true]);
    }
}

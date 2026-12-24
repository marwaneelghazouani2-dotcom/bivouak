<?php

namespace Tests\Feature\Lamiae;

use App\Models\Administrateur;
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

    public function test_un_administrateur_voit_les_liens_de_gestion_dans_le_menu(): void
    {
        $this->actingAs(new Administrateur, 'admin');

        $menu = view('partials.header')->render();

        $this->assertStringContainsString(route('admin.categories'), $menu);
        $this->assertStringContainsString(route('admin.utilisateurs'), $menu);
        $this->assertStringContainsString(route('admin.reservations'), $menu);
        $this->assertStringContainsString(route('admin.premium'), $menu);
        $this->assertStringContainsString(route('admin.reclamations'), $menu);
        $this->assertStringContainsString(route('admin.moderation'), $menu);
    }
}

<?php

namespace Tests\Feature\Marouane;

use App\Models\Client;
use App\Models\Reservation;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/**
 * Tests du tableau de bord du client (Mon espace).
 * Lancer : php artisan test --filter=Marouane
 * Propriétaire : Marouane
 */
class TableauBordTest extends TestCase
{
    use DatabaseTransactions;

    public function test_un_visiteur_est_redirige_vers_la_connexion(): void
    {
        $this->get('/client')->assertRedirect('/connexion');
    }

    public function test_le_client_voit_son_tableau_de_bord(): void
    {
        $this->actingAs(Client::find(1), 'client')
            ->get('/client')
            ->assertOk()
            ->assertSee('Bonjour, Mehdi_L')
            ->assertSee('Vos relevés');
    }

    public function test_la_prochaine_sortie_est_affichee(): void
    {
        Reservation::create([
            'id_client' => 1, 'id_annonce' => 1, 'date_debut' => '2027-01-20', 'date_fin' => '2027-01-22',
            'prix_jour_applique' => 80, 'statut' => Reservation::STATUT_CONFIRMEE,
        ]);

        $this->actingAs(Client::find(1), 'client')
            ->get('/client')
            ->assertOk()
            ->assertSee('Prochaine sortie')
            ->assertSee('Tente 4 places Quechua')
            ->assertSee("jusqu'au 22/01", false);   // false : comparer le HTML tel quel, sans échapper l'apostrophe
    }

    public function test_le_client_ne_voit_pas_les_sorties_d_un_autre(): void
    {
        Reservation::create([
            'id_client' => 2, 'id_annonce' => 2, 'date_debut' => '2027-02-14', 'date_fin' => '2027-02-15',
            'prix_jour_applique' => 40, 'statut' => Reservation::STATUT_CONFIRMEE,
        ]);

        $this->actingAs(Client::find(1), 'client')
            ->get('/client')
            ->assertOk()
            ->assertDontSee("jusqu'au 15/02", false);   // la sortie de Sara n'apparaît pas
    }
}
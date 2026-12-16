<?php

namespace Tests\Feature\Lina;

use App\Models\Client;
use App\Models\Favori;
use App\Models\Partenaire;
use App\Models\Reservation;
use App\Services\Carte;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/**
 * Tests de Lina. Lancer : php artisan test --filter=Lina
 * Propriétaire : Lina
 */
class PagesPubliquesTest extends TestCase
{
    use DatabaseTransactions;

    public function test_l_accueil_et_la_recherche_s_affichent(): void
    {
        $this->get('/')->assertOk();
        $this->get('/recherche')->assertOk();
    }

    public function test_l_api_renvoie_du_json_sans_adresse_exacte(): void
    {
        $reponse = $this->getJson('/api/annonces');

        $reponse->assertOk()
                ->assertJsonStructure([
                    'ok',
                    'annonces' => [
                        '*' => [
                            'id_annonce',
                            'proprietaire',
                            'note_moyenne',
                            'nb_avis',
                            'note_proprietaire',
                            'nb_avis_proprietaire',
                        ],
                    ],
                    'points',
                    'page',
                    'derniere_page',
                    'total',
                ])
                ->assertJsonMissing(['adresse_exacte']);

        foreach ($reponse->json('points') as $point) {
            $this->assertSame(round($point['latitude'], 2), $point['latitude']);
            $this->assertSame(round($point['longitude'], 2), $point['longitude']);
        }
    }

    public function test_la_carte_arrondit_les_coordonnees_exactes(): void
    {
        $points = app(Carte::class)->points([
            (object) [
                'id_annonce' => 1,
                'titre'      => 'Tente',
                'ville'      => 'Imlil',
                'latitude'   => 33.5228,
                'longitude'  => -5.1106,
            ],
        ]);

        $this->assertSame(33.52, $points[0]['latitude']);
        $this->assertSame(-5.11, $points[0]['longitude']);
    }

    public function test_un_prix_invalide_est_refuse(): void
    {
        $this->getJson('/api/annonces?prix_max=abc')->assertStatus(422);
        $this->getJson('/api/annonces?prix_min=100&prix_max=50')->assertStatus(422);
    }

    public function test_une_note_minimale_invalide_est_refusee(): void
    {
        $this->getJson('/api/annonces?note_min=6')->assertStatus(422);
        $this->getJson('/api/annonces?note_min=abc')->assertStatus(422);
        $this->getJson('/api/annonces?note_partenaire_min=6')->assertStatus(422);
        $this->getJson('/api/annonces?note_partenaire_min=abc')->assertStatus(422);
    }

    public function test_une_date_de_debut_seule_est_refusee(): void
    {
        $this->getJson('/api/annonces?date_debut=2026-12-10')->assertStatus(422);
    }

    public function test_la_fiche_et_l_api_des_dates_s_affichent(): void
    {
        $this->get('/annonces/1')
            ->assertOk()
            ->assertSee('Tente 4 places Quechua')
            ->assertSee('carte-interactive')
            ->assertDontSee('adresse_exacte')
            ->assertDontSee('31.63470000')
            ->assertDontSee('-8.00890000');

        $this->getJson('/api/annonces/1/disponibilites')
            ->assertOk()
            ->assertJsonStructure([
                'ok',
                'date_debut_dispo',
                'date_fin_dispo',
                'dates_disponibles',
                'periodes_indisponibles',
            ]);
    }

    public function test_la_fiche_client_affiche_le_nombre_d_objets_loues(): void
    {
        $partenaire = Partenaire::where('email', 'youssef@bivouak.test')->firstOrFail();
        $client = Client::where('email', 'mehdi@bivouak.test')->firstOrFail();
        $reservation = Reservation::create([
            'id_client' => $client->id_client,
            'id_annonce' => 1,
            'date_debut' => '2027-01-20',
            'date_fin' => '2027-01-20',
            'avec_livraison' => false,
            'frais_livraison' => 0,
            'prix_jour_applique' => 80,
            'statut' => Reservation::STATUT_EN_ATTENTE,
        ]);

        try {
            $this->actingAs($partenaire, 'partenaire')
                ->postJson("/api/partenaire/demandes/{$reservation->id_reservation}/accepter")
                ->assertOk();

            $this->get("/partenaire/clients/{$client->id_client}")
                ->assertOk()
                ->assertSee("Nombre d'objets loués :", false)
                ->assertSee('1');
        } finally {
            $reservation->delete();
        }
    }

    public function test_un_favori_peut_etre_ajoute_puis_retiré(): void
    {
        $client = Client::where('email', 'mehdi@bivouak.test')->firstOrFail();
        Favori::where('id_client', $client->id_client)
            ->where('id_annonce', 1)
            ->delete();

        $this->actingAs($client, 'client')
            ->postJson('/api/client/favoris/1')
            ->assertOk()
            ->assertJson(['ok' => true, 'favori' => true]);

        $this->postJson('/api/client/favoris/1')
            ->assertOk()
            ->assertJson(['ok' => true, 'favori' => false]);
    }

    public function test_le_tableau_de_bord_et_le_profil_s_affichent(): void
    {
        $partenaire = Partenaire::where('email', 'youssef@bivouak.test')->firstOrFail();

        $this->actingAs($partenaire, 'partenaire')
            ->get('/partenaire')
            ->assertOk()
            ->assertSee('Espace partenaire')
            ->assertSee('Total gagné')
            ->assertSee('Locations comptées')
            ->assertSee('Gains par mois');

        $this->get('/partenaire/profil')
            ->assertOk()
            ->assertSee($partenaire->nom_complet);
    }
}
<?php

namespace Tests\Feature\Marouane;

use App\Models\Administrateur;
use App\Models\Annonce;
use App\Models\Categorie;
use App\Models\Client;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/**
 * Durée de location selon le matériel : minimum et maximum de jours par catégorie
 * Propriétaire : Marouane
 */
class DureeLocationCategorieTest extends TestCase
{
    use DatabaseTransactions;

    /** Client, annonce active et premier jour réservable */
    private function contexte(): array
    {
        $client  = Client::first();
        $annonce = Annonce::where('statut', 'Active')->first();
        $this->assertNotNull($client, 'Aucun client en base');
        $this->assertNotNull($annonce, 'Aucune annonce active en base');

        $debut = Carbon::today()->max(Carbon::parse($annonce->date_debut_dispo));

        return [$client, $annonce, $debut];
    }

    private function demanderMontant(Client $client, Annonce $annonce, Carbon $debut, int $jours)
    {
        return $this->actingAs($client, 'client')->postJson('/api/client/reservations/montant', [
            'id_annonce' => $annonce->id_annonce,
            'date_debut' => $debut->toDateString(),
            'date_fin'   => $debut->copy()->addDays($jours - 1)->toDateString(),
        ]);
    }

    public function test_libelle_de_la_duree(): void
    {
        $this->assertNull((new Categorie)->libelleDuree());
        $this->assertSame('De 2 à 7 jours', (new Categorie(['duree_min' => 2, 'duree_max' => 7]))->libelleDuree());
        $this->assertSame('3 jour(s) minimum', (new Categorie(['duree_min' => 3]))->libelleDuree());
        $this->assertSame('5 jour(s) maximum', (new Categorie(['duree_max' => 5]))->libelleDuree());
    }

    public function test_location_trop_courte_est_refusee(): void
    {
        [$client, $annonce, $debut] = $this->contexte();
        $annonce->categorie->update(['duree_min' => 3, 'duree_max' => null]);

        $this->demanderMontant($client, $annonce, $debut, 2)
            ->assertStatus(422)
            ->assertJsonValidationErrors('date_fin');
    }

    public function test_location_trop_longue_est_refusee(): void
    {
        [$client, $annonce, $debut] = $this->contexte();
        $annonce->categorie->update(['duree_min' => null, 'duree_max' => 2]);

        $this->demanderMontant($client, $annonce, $debut, 3)
            ->assertStatus(422)
            ->assertJsonValidationErrors('date_fin');
    }

    public function test_location_dans_la_duree_est_acceptee(): void
    {
        [$client, $annonce, $debut] = $this->contexte();
        $annonce->categorie->update(['duree_min' => 2, 'duree_max' => 4]);

        $this->demanderMontant($client, $annonce, $debut, 3)
            ->assertOk()
            ->assertJson(['ok' => true, 'nb_jours' => 3]);
    }

    public function test_admin_refuse_un_minimum_superieur_au_maximum(): void
    {
        $administrateur = Administrateur::query()->first();
        if (! $administrateur) {
            $this->markTestSkipped('La base de démonstration ne contient pas d’administrateur.');
        }

        $this->actingAs($administrateur, 'admin')
            ->postJson('/api/admin/categories', [
                'libelle'   => 'Test durée '.uniqid(),
                'duree_min' => 5,
                'duree_max' => 2,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('duree_max');
    }
}

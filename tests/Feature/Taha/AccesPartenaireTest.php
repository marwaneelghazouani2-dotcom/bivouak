<?php

namespace Tests\Feature\Taha;

use App\Models\Annonce;
use App\Models\Client;
use App\Models\Notification;
use App\Models\Partenaire;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/**
 * Tests de Taha. Lancer : php artisan test --filter=Taha
 * Propriétaire : Taha
 */
class AccesPartenaireTest extends TestCase
{
    use DatabaseTransactions;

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

    public function test_modifier_une_annonce_notifie_les_clients_abonnes(): void
    {
        Client::where('id_client', 1)->update([
            'notifications_actives' => true,
            'statut_compte' => Client::STATUT_ACTIF,
        ]);
        Client::where('id_client', 2)->update(['notifications_actives' => false]);

        $annonce = Annonce::findOrFail(1);
        Notification::where('id_annonce', $annonce->id_annonce)
            ->where('type', Notification::TYPE_ANNONCE_MODIFIEE)
            ->delete();

        $partenaire = Partenaire::findOrFail($annonce->id_partenaire);

        $this->actingAs($partenaire, 'partenaire')
            ->post('/partenaire/annonces/' . $annonce->id_annonce, [
                'titre' => 'Tente modifiée',
                'description' => 'Description modifiée.',
                'prix_jour' => 42,
                'ville' => 'Imlil',
                'latitude' => 31.14,
                'longitude' => -7.92,
                'date_debut_dispo' => $annonce->date_debut_dispo->format('Y-m-d'),
                'date_fin_dispo' => $annonce->date_fin_dispo->format('Y-m-d'),
                'id_categorie' => $annonce->id_categorie,
                'livraison_possible' => 0,
            ])
            ->assertRedirect(route('partenaire.annonces'));

        $this->assertDatabaseHas('NOTIFICATION', [
            'id_client' => 1,
            'id_annonce' => $annonce->id_annonce,
            'type' => Notification::TYPE_ANNONCE_MODIFIEE,
        ]);
        $this->assertDatabaseMissing('NOTIFICATION', [
            'id_client' => 2,
            'id_annonce' => $annonce->id_annonce,
            'type' => Notification::TYPE_ANNONCE_MODIFIEE,
        ]);
    }
}
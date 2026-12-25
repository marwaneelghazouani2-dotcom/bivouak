<?php

namespace Tests\Feature;

use App\Models\Annonce;
use App\Models\Client;
use App\Models\Partenaire;
use App\Models\Reservation;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/**
 * Corrections après la bêta : statuts accentués, prix en MAD, limite de réponse de 24 h.
 * Branche correction/apres-beta — fichiers de plusieurs membres, relus par Taha.
 * Lancer : php artisan test --filter=CorrectionsApresBeta
 */
class CorrectionsApresBetaTest extends TestCase
{
    use DatabaseTransactions;

    public function test_les_statuts_d_annonce_sont_accentues(): void
    {
        $annonce = new Annonce(['titre' => 'Test']);
        $annonce->statut = Annonce::STATUT_ARCHIVEE;

        $this->assertSame('Archivée', $annonce->libelleStatut());
    }

    public function test_la_page_demandes_affiche_montant_en_mad_et_limite_de_reponse(): void
    {
        // Annonce 1 (partenaire 1, 80 MAD/jour) : 3 jours = 240 MAD
        Reservation::create([
            'id_client' => 1, 'id_annonce' => 1, 'date_debut' => '2027-01-20', 'date_fin' => '2027-01-22',
            'avec_livraison' => false, 'frais_livraison' => 0, 'prix_jour_applique' => 80,
            'statut' => Reservation::STATUT_EN_ATTENTE,
        ]);

        $this->actingAs(Partenaire::find(1), 'partenaire')
            ->get('/partenaire/demandes')
            ->assertOk()
            ->assertSee('Du 20/01/2027')
            ->assertSee('240,00 MAD')
            ->assertSee('à traiter avant le');
    }

    public function test_les_nouvelles_demandes_sont_disponibles_pour_une_actualisation_partenaire(): void
    {
        $reservation = Reservation::create([
            'id_client' => 1, 'id_annonce' => 1, 'date_debut' => '2027-01-20', 'date_fin' => '2027-01-22',
            'avec_livraison' => false, 'frais_livraison' => 0, 'prix_jour_applique' => 80,
            'statut' => Reservation::STATUT_EN_ATTENTE,
        ]);

        $response = $this->actingAs(Partenaire::find(1), 'partenaire')
            ->getJson('/api/partenaire/demandes')
            ->assertOk()
            ->assertJsonStructure(['revision', 'html']);

        $this->assertStringContainsString(
            'Réservation n°'.$reservation->id_reservation,
            $response->json('html')
        );
        $this->assertStringContainsString(
            'href="'.route('partenaire.fiche-client', ['id' => 1]).'"',
            $response->json('html')
        );
    }

    public function test_le_partenaire_peut_acceder_aux_demandes_depuis_son_espace(): void
    {
        $this->actingAs(Partenaire::find(1), 'partenaire')
            ->get('/partenaire')
            ->assertOk()
            ->assertSee('Demandes de réservation')
            ->assertSee('href="'.route('partenaire.demandes').'"', false);
    }

    public function test_un_compte_deja_connecte_qui_ouvre_la_connexion_va_sur_son_tableau_de_bord(): void
    {
        $this->actingAs(Client::find(1), 'client')
            ->get('/connexion')
            ->assertRedirect('/client');

        $this->actingAs(Partenaire::find(1), 'partenaire')
            ->get('/inscription')
            ->assertRedirect('/partenaire');
    }
}

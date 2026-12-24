<?php

namespace Tests\Feature\Lamiae;

use App\Models\Client;
use App\Models\Facture;
use App\Models\Partenaire;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * BF-48 · Factures PDF : génération par l'agent et téléchargement réservé aux bonnes personnes.
 * Lancer : php artisan test --filter=FacturePdfTest
 * Propriétaire : Lamiae
 */
class FacturePdfTest extends TestCase
{
    use DatabaseTransactions;

    private int $idReservation;
    private object $annonce;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        // Une location terminée de Mehdi. La période de disponibilité est élargie le temps
        // de l'insertion, pour que le trigger RG10 accepte des dates passées.
        $this->annonce = DB::table('ANNONCE')->where('statut', 'Active')->orderBy('id_annonce')->first();
        $client = Client::where('email', 'mehdi@bivouak.test')->first();

        DB::table('ANNONCE')->where('id_annonce', $this->annonce->id_annonce)
            ->update(['date_debut_dispo' => '2020-01-01']);

        $this->idReservation = DB::table('RESERVATION')->insertGetId([
            'id_client'          => $client->id_client,
            'id_annonce'         => $this->annonce->id_annonce,
            'date_debut'         => '2020-01-10',
            'date_fin'           => '2020-01-12',
            'prix_jour_applique' => 50,
            'statut'             => 'Terminee',
        ]);
    }

    public function test_l_agent_genere_la_facture_d_une_location_terminee(): void
    {
        $this->artisan('agent:factures')->assertSuccessful();

        $facture = Facture::where('id_reservation', $this->idReservation)->first();
        $this->assertNotNull($facture);
        $this->assertSame(150.0, (float) $facture->montant);         // 3 jours × 50 MAD (RG11)
        $this->assertStringStartsWith('factures/', $facture->chemin_pdf);
        Storage::disk('public')->assertExists($facture->chemin_pdf);
    }

    public function test_le_client_telecharge_la_facture_de_sa_location(): void
    {
        $client = Client::where('email', 'mehdi@bivouak.test')->first();

        $reponse = $this->actingAs($client, 'client')->get('/factures/' . $this->idReservation);

        $reponse->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $reponse->getContent());
    }

    public function test_le_partenaire_de_l_annonce_telecharge_la_facture(): void
    {
        $partenaire = Partenaire::find($this->annonce->id_partenaire);

        $this->actingAs($partenaire, 'partenaire')
            ->get('/factures/' . $this->idReservation)
            ->assertOk();
    }

    public function test_un_autre_client_ne_voit_pas_la_facture(): void
    {
        $autre = Client::where('email', 'sara@bivouak.test')->first();

        $this->actingAs($autre, 'client')
            ->get('/factures/' . $this->idReservation)
            ->assertNotFound();
    }

    public function test_un_visiteur_ne_voit_pas_la_facture(): void
    {
        $this->get('/factures/' . $this->idReservation)->assertNotFound();
    }

    public function test_pas_de_facture_avant_la_fin_de_la_location(): void
    {
        DB::table('RESERVATION')->where('id_reservation', $this->idReservation)->update(['statut' => 'Confirmee']);
        $client = Client::where('email', 'mehdi@bivouak.test')->first();

        $this->actingAs($client, 'client')
            ->get('/factures/' . $this->idReservation)
            ->assertNotFound();
    }
}

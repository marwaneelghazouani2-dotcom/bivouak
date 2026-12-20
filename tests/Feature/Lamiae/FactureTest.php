<?php

namespace Tests\Feature\Lamiae;

use App\Models\Annonce;
use App\Models\Client;
use App\Models\Facture;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FactureTest extends TestCase
{
    public function test_un_visiteur_est_renvoye_vers_la_connexion_pour_voir_les_factures(): void
    {
        $this->get(route('client.factures'))->assertRedirect('/connexion');
    }

    public function test_un_client_connecte_peut_ouvrir_sa_page_de_factures(): void
    {
        $client = Client::query()->first();

        if (! $client) {
            $this->markTestSkipped('La base ne contient pas de client de démonstration.');
        }

        $this->actingAs($client, 'client')
            ->get(route('client.factures'))
            ->assertOk()
            ->assertSee('Mes factures');
    }

    public function test_un_client_peut_telecharger_une_facture_associee_a_sa_reservation(): void
    {
        DB::beginTransaction();
        try {
            [$client, $facture] = $this->creerFactureDeTest();
            Storage::fake('local');
            Storage::disk('local')->put($facture->chemin_pdf, 'contenu PDF de test');

            $this->actingAs($client, 'client')
                ->get(route('client.factures.telecharger', ['id' => $facture->id_facture]))
                ->assertOk()
                ->assertHeader('content-type', 'application/pdf');
        } finally {
            DB::rollBack();
        }
    }

    public function test_un_client_ne_peut_pas_telecharger_la_facture_d_un_autre(): void
    {
        DB::beginTransaction();
        try {
            [$client, $facture] = $this->creerFactureDeTest();
            $autreClient = Client::query()->where('id_client', '!=', $client->id_client)->first();

            if (! $autreClient) {
                $this->markTestSkipped('La base ne contient pas un second client.');
            }

            $this->actingAs($autreClient, 'client')
                ->get(route('client.factures.telecharger', ['id' => $facture->id_facture]))
                ->assertNotFound();
        } finally {
            DB::rollBack();
        }
    }

    private function creerFactureDeTest(): array
    {
        $client = Client::query()->first();
        $annonce = Annonce::query()->where('statut', Annonce::STATUT_ACTIVE)->first();

        if (! $client || ! $annonce) {
            $this->markTestSkipped('La base doit contenir un client et une annonce active.');
        }

        $debut = Carbon::parse($annonce->date_debut_dispo)->max(today());
        $finDisponibilite = Carbon::parse($annonce->date_fin_dispo);

        if ($debut->gt($finDisponibilite)) {
            $this->markTestSkipped('Aucune période de location future n’est disponible pour le test.');
        }

        $fin = $debut->copy()->addDay()->min($finDisponibilite);
        $conflit = Reservation::query()
            ->where('id_annonce', $annonce->id_annonce)
            ->whereIn('statut', [
                Reservation::STATUT_EN_ATTENTE,
                Reservation::STATUT_CONFIRMEE,
                Reservation::STATUT_EN_COURS,
                Reservation::STATUT_TERMINEE,
            ])
            ->whereDate('date_debut', '<=', $fin)
            ->whereDate('date_fin', '>=', $debut)
            ->exists();

        if ($conflit) {
            $this->markTestSkipped('Aucune période libre pour créer une réservation temporaire.');
        }

        $reservation = Reservation::query()->create([
            'id_client' => $client->id_client,
            'id_annonce' => $annonce->id_annonce,
            'date_debut' => $debut->toDateString(),
            'date_fin' => $fin->toDateString(),
            'prix_jour_applique' => $annonce->prix_jour,
            'statut' => Reservation::STATUT_TERMINEE,
        ]);

        $facture = Facture::query()->create([
            'id_reservation' => $reservation->id_reservation,
            'numero' => 'TEST-'.bin2hex(random_bytes(6)),
            'date_emission' => now()->toDateString(),
            'montant' => $reservation->montantTotal(),
            'chemin_pdf' => 'factures/test-'.bin2hex(random_bytes(6)).'.pdf',
        ]);

        return [$client, $facture];
    }
}

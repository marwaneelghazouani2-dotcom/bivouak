<?php

namespace Tests\Feature\Ilyass;

use App\Models\Annonce;
use App\Models\Client;
use App\Models\Partenaire;
use App\Models\Reservation;
use Carbon\Carbon;
use Tests\TestCase;

class ReservationTest extends TestCase
{
    private function contexte(): array
    {
        $client  = Client::first();
        $annonce = Annonce::where('statut', 'Active')->first();
        $this->assertNotNull($client, 'Aucun client en base');
        $this->assertNotNull($annonce, 'Aucune annonce active en base');

        $debut = Carbon::today()->max(Carbon::parse($annonce->date_debut_dispo));

        return [$client, $annonce, $debut];
    }

    public function test_non_connecte_est_refuse(): void
    {
        $this->postJson('/api/client/reservations/montant', [])->assertStatus(401);
    }

    public function test_montant_calcule_selon_rg11(): void
    {
        [$client, $annonce, $debut] = $this->contexte();

        $this->actingAs($client, 'client')
            ->postJson('/api/client/reservations/montant', [
                'id_annonce' => $annonce->id_annonce,
                'date_debut' => $debut->toDateString(),
                'date_fin'   => $debut->copy()->addDays(2)->toDateString(),
            ])
            ->assertOk()
            ->assertJson([
                'ok'            => true,
                'nb_jours'      => 3,
                'montant_total' => round(3 * (float) $annonce->prix_jour, 2),
            ]);
    }

    public function test_date_fin_avant_debut_est_refusee(): void
    {
        [$client, $annonce, $debut] = $this->contexte();

        $this->actingAs($client, 'client')
            ->postJson('/api/client/reservations/montant', [
                'id_annonce' => $annonce->id_annonce,
                'date_debut' => $debut->copy()->addDays(5)->toDateString(),
                'date_fin'   => $debut->toDateString(),
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('date_fin');
    }

    public function test_reservation_hors_periode_est_refusee_par_le_trigger(): void
    {
        [$client, $annonce] = $this->contexte();

        $hors = Carbon::parse($annonce->date_fin_dispo)->addYears(1);

        $this->actingAs($client, 'client')
            ->postJson('/api/client/reservations', [
                'id_annonce' => $annonce->id_annonce,
                'date_debut' => $hors->toDateString(),
                'date_fin'   => $hors->copy()->addDay()->toDateString(),
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('dates');
    }

       private function creerReservation(Client $client, Annonce $annonce, Carbon $debut): Reservation
    {
        return Reservation::create([
            'id_client'          => $client->id_client,
            'id_annonce'         => $annonce->id_annonce,
            'date_debut'         => $debut->toDateString(),
            'date_fin'           => $debut->copy()->addDay()->toDateString(),
            'avec_livraison'     => false,
            'frais_livraison'    => 0,
            'prix_jour_applique' => $annonce->prix_jour,
            'statut'             => Reservation::STATUT_EN_ATTENTE,
        ]);
    }

    public function test_un_client_ne_peut_pas_annuler_la_reservation_d_un_autre(): void
    {
        [$client, $annonce, $debut] = $this->contexte();
        $autre = Client::where('id_client', '<>', $client->id_client)->first();
        $this->assertNotNull($autre, 'Il faut au moins 2 clients en base');

        $reservation = $this->creerReservation($autre, $annonce, $debut->copy()->addDays(10));

        try {
            $this->actingAs($client, 'client')
                ->postJson("/api/client/reservations/{$reservation->id_reservation}/annuler")
                ->assertStatus(403);

            $this->assertSame(Reservation::STATUT_EN_ATTENTE, $reservation->fresh()->statut);
        } finally {
            $reservation->delete();
        }
    }

    public function test_le_proprietaire_peut_annuler_sa_reservation(): void
    {
        [$client, $annonce, $debut] = $this->contexte();

        $reservation = $this->creerReservation($client, $annonce, $debut->copy()->addDays(20));

        try {
            $this->actingAs($client, 'client')
                ->postJson("/api/client/reservations/{$reservation->id_reservation}/annuler")
                ->assertOk()
                ->assertJson(['ok' => true, 'statut' => Reservation::STATUT_ANNULEE]);
        } finally {
            $reservation->delete();
        }
    }

    public function test_le_client_voit_sans_recharger_le_statut_change_par_le_partenaire(): void
    {
        [$client, $annonce, $debut] = $this->contexte();
        $reservation = $this->creerReservation($client, $annonce, $debut->copy()->addDays(20));
        $partenaire = Partenaire::findOrFail($annonce->id_partenaire);

        try {
            $this->actingAs($partenaire, 'partenaire')
                ->postJson("/api/partenaire/demandes/{$reservation->id_reservation}/accepter")
                ->assertOk()
                ->assertJson(['statut' => Reservation::STATUT_CONFIRMEE]);

            $response = $this->actingAs($client, 'client')
                ->getJson('/api/client/reservations')
                ->assertOk();

            $this->assertStringContainsString(
                $reservation->id_reservation.':'.Reservation::STATUT_CONFIRMEE,
                $response->json('revision')
            );
            $this->assertStringContainsString('Confirmée', $response->json('html'));
        } finally {
            $reservation->delete();
        }
    }

    public function test_le_client_voit_sans_recharger_le_refus_du_partenaire(): void
    {
        [$client, $annonce, $debut] = $this->contexte();
        $reservation = $this->creerReservation($client, $annonce, $debut->copy()->addDays(20));
        $partenaire = Partenaire::findOrFail($annonce->id_partenaire);

        try {
            $this->actingAs($partenaire, 'partenaire')
                ->postJson("/api/partenaire/demandes/{$reservation->id_reservation}/refuser")
                ->assertOk()
                ->assertJson(['statut' => Reservation::STATUT_REFUSEE]);

            $response = $this->actingAs($client, 'client')
                ->getJson('/api/client/reservations')
                ->assertOk();

            $this->assertStringContainsString(
                $reservation->id_reservation.':'.Reservation::STATUT_REFUSEE,
                $response->json('revision')
            );
            $this->assertStringContainsString('Refusée', $response->json('html'));
        } finally {
            $reservation->delete();
        }
    }
}
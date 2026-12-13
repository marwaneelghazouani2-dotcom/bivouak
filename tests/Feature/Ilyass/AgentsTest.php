<?php

namespace Tests\Feature\Ilyass;

use App\Mail\RappelLocationMail;
use App\Models\Annonce;
use App\Models\Client;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AgentsTest extends TestCase
{
    use DatabaseTransactions; // tout est annulé à la fin de chaque test

    /** Crée une réservation, ou ignore le test si l'annonce de démonstration ne s'y prête pas */
    private function reservation(string $statut, Carbon $debut, Carbon $fin): Reservation
    {
        $annonce = Annonce::where('statut', 'Active')
            ->where('date_debut_dispo', '<=', $debut->toDateString())
            ->where('date_fin_dispo', '>=', $fin->toDateString())
            ->first();

        if (! $annonce) {
            $this->markTestSkipped('Aucune annonce active dont la période couvre ces dates');
        }

        return Reservation::create([
            'id_client'          => Client::first()->id_client,
            'id_annonce'         => $annonce->id_annonce,
            'date_debut'         => $debut->toDateString(),
            'date_fin'           => $fin->toDateString(),
            'avec_livraison'     => false,
            'frais_livraison'    => 0,
            'prix_jour_applique' => $annonce->prix_jour,
            'statut'             => $statut,
        ]);
    }

    public function test_une_reservation_confirmee_dont_la_date_est_arrivee_passe_en_cours(): void
    {
        $r = $this->reservation('Confirmee', Carbon::today(), Carbon::today()->addDays(3));

        $this->artisan('agent:statuts')->assertSuccessful();

        $this->assertSame('En cours', $r->fresh()->statut);
    }

    public function test_une_reservation_confirmee_dans_le_futur_ne_change_pas(): void
    {
        $r = $this->reservation('Confirmee', Carbon::today()->addDays(2), Carbon::today()->addDays(4));

        $this->artisan('agent:statuts')->assertSuccessful();

        $this->assertSame('Confirmee', $r->fresh()->statut);
    }

    public function test_une_reservation_en_attente_n_est_jamais_demarree(): void
    {
        $r = $this->reservation('En attente', Carbon::today(), Carbon::today()->addDays(3));

        $this->artisan('agent:statuts')->assertSuccessful();

        $this->assertSame('En attente', $r->fresh()->statut);
    }

    public function test_rappel_de_debut_envoye_la_veille(): void
    {
        Mail::fake();
        $this->reservation('Confirmee', Carbon::tomorrow(), Carbon::tomorrow()->addDays(2));

        $this->artisan('agent:rappels')->assertSuccessful();

        Mail::assertSent(RappelLocationMail::class, fn ($m) => $m->moment === 'debut');
    }

    public function test_pas_de_rappel_si_la_location_est_loin(): void
    {
        Mail::fake();
        $this->reservation('Confirmee', Carbon::today()->addDays(5), Carbon::today()->addDays(6));

        $this->artisan('agent:rappels')->assertSuccessful();

        Mail::assertNotSent(RappelLocationMail::class);
    }
    
    public function test_une_demande_sans_reponse_depuis_24_h_est_refusee(): void
    {
        $r = $this->reservation('En attente', Carbon::today()->addDays(5), Carbon::today()->addDays(6));
        $r->date_demande = now()->subHours(25);
        $r->save();

        $this->artisan('agent:statuts')->assertSuccessful();

        $this->assertSame('Refusee', $r->fresh()->statut);
    }

    public function test_une_demande_recente_reste_en_attente(): void
    {
        $r = $this->reservation('En attente', Carbon::today()->addDays(5), Carbon::today()->addDays(6));
        $r->date_demande = now()->subHours(2);
        $r->save();

        $this->artisan('agent:statuts')->assertSuccessful();

        $this->assertSame('En attente', $r->fresh()->statut);
    }

    public function test_l_email_de_rappel_contient_l_annonce_et_la_date(): void
    {
        $r = $this->reservation('Confirmee', Carbon::tomorrow(), Carbon::tomorrow()->addDays(2));

        $html = (new RappelLocationMail($r->load('annonce'), 'debut'))->render();

        $this->assertStringContainsString($r->annonce->titre, $html);
        $this->assertStringContainsString(Carbon::tomorrow()->format('d/m/Y'), $html);
    }
}
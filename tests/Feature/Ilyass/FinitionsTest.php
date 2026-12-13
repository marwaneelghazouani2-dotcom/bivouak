<?php

namespace Tests\Feature\Ilyass;

use App\Mail\CodeConnexionMail;
use App\Models\Client;
use App\Models\Reservation;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * Finitions de la bêta : email du code, montant et statuts dans « Mes réservations ».
 * Lancer : php artisan test --filter=Ilyass
 * Propriétaire : Ilyass
 */
class FinitionsTest extends TestCase
{
    use DatabaseTransactions;

    public function test_le_code_de_connexion_est_envoye_par_email(): void
    {
        Mail::fake();

        $this->post('/connexion', ['email' => 'mehdi@bivouak.test', 'mot_de_passe' => 'motdepasse'])
            ->assertRedirect('/connexion/verification');

        Mail::assertSent(CodeConnexionMail::class, function (CodeConnexionMail $mail) {
            return $mail->hasTo('mehdi@bivouak.test') && strlen($mail->donnees['code']) === 6;
        });
    }

    public function test_le_montant_suit_rg11(): void
    {
        // 3 jours (20, 21, 22) × 80 + 30 de livraison = 270
        $r = new Reservation(['date_debut' => '2027-01-20', 'date_fin' => '2027-01-22',
            'prix_jour_applique' => 80, 'frais_livraison' => 30]);

        $this->assertSame(3, $r->nbJours());
        $this->assertSame(270.0, $r->montantTotal());
    }

    public function test_mes_reservations_affiche_montant_et_statut_accentue(): void
    {
        Reservation::create([
            'id_client' => 1, 'id_annonce' => 1, 'date_debut' => '2027-01-20', 'date_fin' => '2027-01-22',
            'prix_jour_applique' => 80, 'frais_livraison' => 0, 'statut' => Reservation::STATUT_CONFIRMEE,
        ]);

        $this->actingAs(Client::find(1), 'client')
            ->get('/client/reservations')
            ->assertOk()
            ->assertSee('240 MAD')
            ->assertSee('statut--confirmee', false)   // badge de statut
            ->assertSee('Confirmée');
    }
}
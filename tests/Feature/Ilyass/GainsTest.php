<?php

namespace Tests\Feature\Ilyass;

use App\Models\Reservation;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/**
 * Calcul des gains du partenaire (utilisé par le tableau de bord de Lina).
 * Lancer : php artisan test --filter=Gains
 * Propriétaire : Ilyass
 */
class GainsTest extends TestCase
{
    use DatabaseTransactions;

    private function reserver(string $debut, string $fin, string $statut): void
    {
        // Annonce 1 = « Tente 4 places Quechua » du partenaire 1, 80 MAD par jour
        Reservation::create([
            'id_client' => 1, 'id_annonce' => 1, 'date_debut' => $debut, 'date_fin' => $fin,
            'avec_livraison' => false, 'frais_livraison' => 0, 'prix_jour_applique' => 80, 'statut' => $statut,
        ]);
    }

    public function test_les_gains_comptent_les_locations_en_cours_et_terminees(): void
    {
        $avant = Reservation::gainsPartenaire(1);   // ce qui existe déjà dans la base

        $this->reserver('2027-01-03', '2027-01-05', Reservation::STATUT_TERMINEE);   // 3 j × 80 = 240
        $this->reserver('2027-01-08', '2027-01-09', Reservation::STATUT_EN_COURS);   // 2 j × 80 = 160
        $this->reserver('2027-01-12', '2027-01-13', Reservation::STATUT_CONFIRMEE);  // à venir : 160
        $this->reserver('2027-01-16', '2027-01-17', Reservation::STATUT_EN_ATTENTE); // ne compte pas

        $apres = Reservation::gainsPartenaire(1);

        $this->assertEqualsWithDelta(400, $apres['total'] - $avant['total'], 0.01);
        $this->assertSame(2, $apres['locations'] - $avant['locations']);
        $this->assertEqualsWithDelta(160, $apres['a_venir'] - $avant['a_venir'], 0.01);
        $this->assertEqualsWithDelta(400, ($apres['par_mois']['2027-01'] ?? 0) - ($avant['par_mois']['2027-01'] ?? 0), 0.01);
    }

    public function test_un_partenaire_sans_annonce_n_a_aucun_gain(): void
    {
        $this->assertSame(
            ['total' => 0.0, 'locations' => 0, 'a_venir' => 0.0, 'par_mois' => []],
            Reservation::gainsPartenaire(999999)
        );
    }
}
<?php

namespace Tests\Feature\Lamiae;

use App\Models\Administrateur;
use App\Models\Client;
use App\Models\Partenaire;
use Tests\TestCase;

class AdministrationEvaluationValidationTest extends TestCase
{
    public function test_un_administrateur_ne_peut_pas_utiliser_un_type_de_compte_inconnu(): void
    {
        $this->actingAs(new Administrateur, 'admin')
            ->postJson('/api/admin/utilisateurs/inconnu/1/bloquer')
            ->assertUnprocessable()
            ->assertJsonValidationErrors('type');
    }

    public function test_le_client_ne_peut_pas_depasse_une_note_de_cinq(): void
    {
        $this->actingAs(new Client, 'client')
            ->postJson('/api/client/evaluations', [
                'id_reservation' => 1,
                'note_objet' => 6,
                'note_partenaire' => 5,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('note_objet');
    }

    public function test_le_partenaire_ne_peut_pas_utiliser_une_note_inferieure_a_un(): void
    {
        $this->actingAs(new Partenaire, 'partenaire')
            ->postJson('/api/partenaire/evaluations', [
                'id_reservation' => 1,
                'note_client' => 0,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('note_client');
    }

    public function test_un_motif_inconnu_ne_peut_pas_etre_utilise_pour_signaler_un_avis(): void
    {
        $this->actingAs(new Client, 'client')
            ->postJson(route('client.avis-partenaire.signaler', ['id' => 1]), [
                'motif' => 'Motif non autorisé',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('motif');
    }

    public function test_un_motif_inconnu_ne_peut_pas_etre_utilise_pour_signaler_une_annonce(): void
    {
        $this->actingAs(new Client, 'client')
            ->postJson(route('client.annonces.signaler', ['id' => 1]), [
                'motif' => 'Motif non autorisé',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('motif');
    }
}

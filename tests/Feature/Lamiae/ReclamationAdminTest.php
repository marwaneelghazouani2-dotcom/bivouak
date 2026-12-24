<?php

namespace Tests\Feature\Lamiae;

use App\Models\Administrateur;
use App\Models\Conversation;
use App\Models\Reclamation;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ReclamationAdminTest extends TestCase
{
    use DatabaseTransactions;

    public function test_les_pages_de_reclamation_et_de_conversation_sont_reservees_a_l_administration(): void
    {
        $this->get(route('admin.reclamations'))->assertRedirect('/connexion');
        $this->get(route('admin.conversations.afficher', ['id' => 1]))->assertRedirect('/connexion');
    }

    public function test_un_admin_peut_filtrer_les_reclamations_par_statut(): void
    {
        $this->actingAs(new Administrateur, 'admin')
            ->get(route('admin.reclamations', ['statut' => Reclamation::STATUT_NOUVELLE]))
            ->assertOk()
            ->assertSee('Nouvelles')
            ->assertSee('Tous les statuts');
    }

    public function test_un_admin_peut_rechercher_une_reclamation_par_motif(): void
    {
        $conversation = Conversation::query()->first();

        if (! $conversation) {
            $this->markTestSkipped('La base doit contenir une conversation pour ce test.');
        }

        Reclamation::query()->create([
            'id_client' => $conversation->id_client,
            'id_conversation' => $conversation->id_conversation,
            'motif' => 'Recherche précise reclamation',
            'description' => 'Signalement de test.',
            'statut' => Reclamation::STATUT_NOUVELLE,
        ]);

        $this->actingAs(new Administrateur, 'admin')
            ->get(route('admin.reclamations', ['recherche' => 'Recherche précise']))
            ->assertOk()
            ->assertSee('Recherche précise reclamation')
            ->assertSee('1 résultat');
    }

    public function test_un_admin_peut_consulter_une_conversation_en_lecture_seule(): void
    {
        $conversation = Conversation::query()->first();

        if (! $conversation) {
            $this->markTestSkipped('La base doit contenir une conversation pour ce test.');
        }

        $this->actingAs(new Administrateur, 'admin')
            ->get(route('admin.conversations.afficher', ['id' => $conversation->id_conversation]))
            ->assertOk()
            ->assertSee('Messages')
            ->assertDontSee('Consultation en lecture seule du contexte associé à la réclamation.')
            ->assertSee('Retour aux réclamations');
    }
}

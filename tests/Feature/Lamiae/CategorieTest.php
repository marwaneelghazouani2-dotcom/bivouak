<?php

namespace Tests\Feature\Lamiae;

use App\Models\Administrateur;
use App\Models\Categorie;
use Tests\TestCase;

class CategorieTest extends TestCase
{
    public function test_un_visiteur_ne_peut_pas_acceder_aux_categories(): void
    {
        $this->get('/admin/categories')->assertRedirect('/connexion');
    }

    public function test_un_administrateur_peut_ajouter_une_categorie(): void
    {
        $administrateur = Administrateur::query()->first();

        if (! $administrateur) {
            $this->markTestSkipped('La base de démonstration ne contient pas d’administrateur.');
        }

        $libelle = 'Test catégorie '.uniqid();

        $this->actingAs($administrateur, 'admin')
            ->postJson('/api/admin/categories', [
                'libelle' => $libelle,
                'description' => 'Catégorie créée par le test.',
            ])
            ->assertCreated()
            ->assertJson(['ok' => true]);

        $this->assertDatabaseHas('CATEGORIE', ['libelle' => $libelle]);
        Categorie::query()->where('libelle', $libelle)->delete();
    }

    public function test_la_creation_refuse_un_libelle_deja_utilise(): void
    {
        $administrateur = Administrateur::query()->first();

        if (! $administrateur) {
            $this->markTestSkipped('La base de démonstration ne contient pas d’administrateur.');
        }

        $categorie = Categorie::query()->first();
        if (! $categorie) {
            $this->markTestSkipped('La base de démonstration ne contient pas de catégorie.');
        }

        $this->actingAs($administrateur, 'admin')
            ->postJson('/api/admin/categories', ['libelle' => $categorie->libelle])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['libelle']);
    }
}

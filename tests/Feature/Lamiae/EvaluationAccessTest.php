<?php

namespace Tests\Feature\Lamiae;

use App\Models\Annonce;
use App\Models\Client;
use App\Models\EvaluationClient;
use App\Models\EvaluationPartenaire;
use App\Models\Partenaire;
use App\Models\PeriodeIndisponible;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class EvaluationAccessTest extends TestCase
{
    use DatabaseTransactions;

    public function test_un_client_connecte_peut_ouvrir_la_liste_de_ses_evaluations(): void
    {
        $this->actingAs(new Client, 'client')
            ->get(route('client.evaluations.index'))
            ->assertOk()
            ->assertSee('Évaluations à donner');
    }

    public function test_un_partenaire_connecte_peut_ouvrir_la_liste_des_clients_a_evaluer(): void
    {
        $this->actingAs(new Partenaire, 'partenaire')
            ->get(route('partenaire.evaluations.index'))
            ->assertOk()
            ->assertSee('Évaluations des clients');
    }

    public function test_la_liste_client_mene_au_formulaire_de_la_reservation(): void
    {
        [$client, $reservation] = $this->creerReservationTerminee();
        $urlFormulaire = route('client.evaluations', ['reservationId' => $reservation->id_reservation]);

        $this->actingAs($client, 'client')
            ->get(route('client.evaluations.index'))
            ->assertOk()
            ->assertSee($urlFormulaire);

        $this->get($urlFormulaire)
            ->assertOk()
            ->assertSee('Évaluer la location')
            ->assertSee('name="note_objet"', false)
            ->assertSee('name="note_partenaire"', false)
            ->assertSee('name="criteres_objet[', false)
            ->assertSee('name="criteres_partenaire[', false);
    }

    public function test_la_liste_partenaire_mene_a_la_fiche_et_au_formulaire_du_client(): void
    {
        [$client, $reservation, $partenaire] = $this->creerReservationTerminee();
        $urlFiche = route('partenaire.fiche-client', ['id' => $client->id_client]);

        $this->actingAs($partenaire, 'partenaire')
            ->get(route('partenaire.evaluations.index'))
            ->assertOk()
            ->assertSee('Sympathie du client')
            ->assertSee('name="note_client"', false)
            ->assertSee('name="criteres_client[', false)
            ->assertSee($urlFiche, false);

        $this->get(route('partenaire.fiche-client', ['id' => $client->id_client]))
            ->assertOk()
            ->assertDontSee('Sympathie du client');
    }

    public function test_un_client_peut_consulter_les_avis_publies_d_un_partenaire(): void
    {
        [$client, $reservation, $partenaire] = $this->creerReservationTerminee();
        EvaluationClient::query()->create([
            'id_reservation' => $reservation->id_reservation,
            'note_objet' => 4,
            'note_partenaire' => 5,
            'criteres_objet' => ['Propreté' => 4],
            'criteres_partenaire' => ['Ponctualité' => 5],
            'commentaire' => 'Partenaire ponctuel et attentif.',
            'statut_publication' => EvaluationClient::PUBLICATION_PUBLIE,
            'date_publication' => now(),
        ]);

        $this->actingAs($client, 'client')
            ->get(route('client.partenaires.avis', ['id' => $partenaire->id_partenaire]))
            ->assertOk()
            ->assertSee('Avis sur '.$partenaire->surnom)
            ->assertSee('5,00', false)
            ->assertSee('/5', false)
            ->assertSee('Partenaire ponctuel et attentif.')
            ->assertSee($reservation->annonce->titre);
    }

    public function test_un_client_peut_signaler_une_evaluation_publiee_du_partenaire(): void
    {
        [$client, $reservation] = $this->creerReservationTerminee();
        $evaluation = EvaluationPartenaire::query()->create([
            'id_reservation' => $reservation->id_reservation,
            'note_client' => 4,
            'commentaire' => 'Avis à examiner.',
            'statut_publication' => EvaluationPartenaire::PUBLICATION_PUBLIE,
            'date_publication' => now(),
        ]);

        $this->actingAs($client, 'client')
            ->post(route('client.avis-partenaire.signaler', ['id' => $evaluation->id_eval_partenaire]), [
                'motif' => 'Autre',
                'description' => 'Merci de vérifier cet avis.',
            ])
            ->assertRedirect()
            ->assertSessionHas('succes');

        $this->assertDatabaseHas('SIGNALEMENT_AVIS', [
            'id_eval_partenaire' => $evaluation->id_eval_partenaire,
            'id_client' => $client->id_client,
            'motif' => 'Autre',
            'statut' => 'Nouvelle',
        ]);

        $this->post(route('client.avis-partenaire.signaler', ['id' => $evaluation->id_eval_partenaire]), [
            'motif' => 'Spam ou publicité',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('avis');
    }

    public function test_un_partenaire_peut_signaler_un_avis_recu(): void
    {
        [$client, $reservation, $partenaire] = $this->creerReservationTerminee();
        $evaluation = EvaluationClient::query()->create([
            'id_reservation' => $reservation->id_reservation,
            'note_objet' => 4,
            'note_partenaire' => 2,
            'commentaire' => 'Avis à examiner par le partenaire.',
            'statut_publication' => EvaluationClient::PUBLICATION_PUBLIE,
            'date_publication' => now(),
        ]);

        $this->actingAs($partenaire, 'partenaire')
            ->get(route('partenaire.avis.index'))
            ->assertOk()
            ->assertSee('Avis à examiner par le partenaire.')
            ->assertSee(route('partenaire.avis.signaler', ['id' => $evaluation->id_eval_client]), false);

        $this->post(route('partenaire.avis.signaler', ['id' => $evaluation->id_eval_client]), [
            'motif' => 'Information inexacte',
        ])->assertRedirect()->assertSessionHas('succes');

        $this->assertDatabaseHas('SIGNALEMENT_AVIS', [
            'id_eval_client' => $evaluation->id_eval_client,
            'id_partenaire' => $partenaire->id_partenaire,
            'motif' => 'Information inexacte',
        ]);
    }

    public function test_un_client_peut_signaler_une_annonce_active(): void
    {
        [$client, $reservation] = $this->creerReservationTerminee();

        $this->actingAs($client, 'client')
            ->post(route('client.annonces.signaler', ['id' => $reservation->id_annonce]), [
                'motif' => 'Information inexacte',
                'description' => 'Le descriptif ne correspond pas au matériel.',
            ])
            ->assertRedirect()
            ->assertSessionHas('succes');

        $this->assertDatabaseHas('SIGNALEMENT_ANNONCE', [
            'id_annonce' => $reservation->id_annonce,
            'id_client' => $client->id_client,
            'motif' => 'Information inexacte',
            'statut' => 'Nouvelle',
        ]);
    }

    public function test_une_demande_affiche_un_lien_vers_le_profil_du_client(): void
    {
        [$client, $reservation, $partenaire] = $this->creerReservationTerminee();
        $reservation->statut = Reservation::STATUT_EN_ATTENTE;
        $reservation->save();

        $this->actingAs($partenaire, 'partenaire')
            ->get(route('partenaire.demandes'))
            ->assertOk()
            ->assertSee('Voir le profil et les avis')
            ->assertSee(route('partenaire.fiche-client', ['id' => $client->id_client]), false);
    }

    public function test_la_fiche_client_affiche_les_avis_publies_et_masque_ceux_en_attente(): void
    {
        [$client, $reservation, $partenaire] = $this->creerReservationTerminee();
        EvaluationPartenaire::query()->create([
            'id_reservation' => $reservation->id_reservation,
            'note_client' => 5,
            'commentaire' => 'Client ponctuel et soigneux.',
            'statut_publication' => EvaluationPartenaire::PUBLICATION_PUBLIE,
            'date_publication' => now(),
        ]);

        $autreAnnonce = Annonce::query()
            ->where('statut', Annonce::STATUT_ACTIVE)
            ->where('id_annonce', '<>', $reservation->id_annonce)
            ->first();

        if (! $autreAnnonce) {
            $this->markTestSkipped('Une deuxième annonce active est nécessaire.');
        }

        $debut = Carbon::parse($autreAnnonce->date_debut_dispo)->max(today());
        $finDisponibilite = Carbon::parse($autreAnnonce->date_fin_dispo);
        while ($debut->lte($finDisponibilite)) {
            $date = $debut->toDateString();
            $chevauchement = Reservation::query()
                ->where('id_annonce', $autreAnnonce->id_annonce)
                ->whereIn('statut', [
                    Reservation::STATUT_EN_ATTENTE,
                    Reservation::STATUT_CONFIRMEE,
                    Reservation::STATUT_EN_COURS,
                    Reservation::STATUT_TERMINEE,
                ])
                ->whereDate('date_debut', '<=', $date)
                ->whereDate('date_fin', '>=', $date)
                ->exists();
            $periodeIndisponible = PeriodeIndisponible::query()
                ->where('id_annonce', $autreAnnonce->id_annonce)
                ->whereDate('date_debut', '<=', $date)
                ->whereDate('date_fin', '>=', $date)
                ->exists();

            if (! $chevauchement && ! $periodeIndisponible) {
                break;
            }

            $debut->addDay();
        }

        if ($debut->gt($finDisponibilite)) {
            $this->markTestSkipped('Aucune date libre pour créer une deuxième réservation.');
        }

        $reservationEnAttente = Reservation::query()->create([
            'id_client' => $client->id_client,
            'id_annonce' => $autreAnnonce->id_annonce,
            'date_debut' => $debut->toDateString(),
            'date_fin' => $debut->toDateString(),
            'avec_livraison' => false,
            'frais_livraison' => 0,
            'prix_jour_applique' => $autreAnnonce->prix_jour,
            'statut' => Reservation::STATUT_TERMINEE,
        ]);
        EvaluationPartenaire::query()->create([
            'id_reservation' => $reservationEnAttente->id_reservation,
            'note_client' => 1,
            'commentaire' => 'Commentaire encore en attente.',
            'statut_publication' => EvaluationPartenaire::PUBLICATION_EN_ATTENTE,
        ]);

        $this->actingAs($partenaire, 'partenaire')
            ->get(route('partenaire.fiche-client', ['id' => $client->id_client]))
            ->assertOk()
            ->assertSee('Avis publiés à propos du client')
            ->assertSee('Client ponctuel et soigneux.')
            ->assertSee('5/5')
            ->assertDontSee('Historique des réservations')
            ->assertDontSee('Évaluer le client')
            ->assertDontSee('Commentaire encore en attente.');
    }

    public function test_un_client_voit_l_evaluation_publiee_du_partenaire_sur_sa_reservation(): void
    {
        [$client, $reservation] = $this->creerReservationTerminee();
        EvaluationPartenaire::query()->create([
            'id_reservation' => $reservation->id_reservation,
            'note_client' => 5,
            'commentaire' => 'Client ponctuel et soigneux.',
            'statut_publication' => EvaluationPartenaire::PUBLICATION_PUBLIE,
            'date_publication' => now(),
        ]);

        $this->actingAs($client, 'client')
            ->get(route('client.reservations'))
            ->assertOk()
            ->assertSee('Évaluation du partenaire')
            ->assertSee('Client ponctuel et soigneux.')
            ->assertSee('5/5');
    }

    public function test_un_client_ne_voit_pas_l_evaluation_du_partenaire_tant_qu_elle_n_est_pas_publiee(): void
    {
        [$client, $reservation] = $this->creerReservationTerminee();
        EvaluationPartenaire::query()->create([
            'id_reservation' => $reservation->id_reservation,
            'note_client' => 1,
            'commentaire' => 'Commentaire encore en attente.',
            'statut_publication' => EvaluationPartenaire::PUBLICATION_EN_ATTENTE,
        ]);

        $this->actingAs($client, 'client')
            ->get(route('client.reservations'))
            ->assertOk()
            ->assertDontSee('Évaluation du partenaire')
            ->assertDontSee('Commentaire encore en attente.');
    }

    public function test_les_listes_d_evaluations_sont_protegees(): void
    {
        $this->get(route('client.evaluations.index'))->assertRedirect('/connexion');
        $this->get(route('client.partenaires.avis', ['id' => 1]))->assertRedirect('/connexion');
        $this->get(route('partenaire.evaluations.index'))->assertRedirect('/connexion');
        $this->get(route('partenaire.avis.index'))->assertRedirect('/connexion');
    }

    private function creerReservationTerminee(): array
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
        $statutsActifs = [
            Reservation::STATUT_EN_ATTENTE,
            Reservation::STATUT_CONFIRMEE,
            Reservation::STATUT_EN_COURS,
            Reservation::STATUT_TERMINEE,
        ];
        $chevauchement = Reservation::query()
            ->where('id_annonce', $annonce->id_annonce)
            ->whereIn('statut', $statutsActifs)
            ->whereDate('date_debut', '<=', $fin)
            ->whereDate('date_fin', '>=', $debut)
            ->exists();
        $periodeIndisponible = PeriodeIndisponible::query()
            ->where('id_annonce', $annonce->id_annonce)
            ->whereDate('date_debut', '<=', $fin)
            ->whereDate('date_fin', '>=', $debut)
            ->exists();

        if ($chevauchement || $periodeIndisponible) {
            $this->markTestSkipped('Aucune période libre pour créer une réservation temporaire.');
        }

        $reservation = Reservation::query()->create([
            'id_client' => $client->id_client,
            'id_annonce' => $annonce->id_annonce,
            'date_debut' => $debut->toDateString(),
            'date_fin' => $fin->toDateString(),
            'avec_livraison' => false,
            'frais_livraison' => 0,
            'prix_jour_applique' => $annonce->prix_jour,
            'statut' => Reservation::STATUT_TERMINEE,
        ]);

        return [$client, $reservation, Partenaire::query()->findOrFail($annonce->id_partenaire)];
    }
}

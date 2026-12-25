<?php

namespace Database\Seeders;

use App\Models\Reservation;
use App\Services\Factures;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Données de démonstration autour des comptes de test du professeur
 * (prof.client, prof.partenaire, prof.admin @bivouak.test).
 *
 * À lancer une seule fois sur la base en ligne :
 *   php artisan db:seed --class=DemonstrationSeeder --force
 *
 * Le script peut être relancé : les données de base ne sont créées qu'une fois, puis les compléments
 * (factures, signalements, avis à laisser) sont ajoutés seulement s'ils manquent.
 *
 * Toutes les insertions passent par les triggers MariaDB (RG9, RG10, évaluation après location terminée).
 * Propriétaire : Marouane
 */
class DemonstrationSeeder extends Seeder
{
    private const TITRE_REPERE = 'Réchaud à gaz et kit cuisine de camping';

    public function run(): void
    {
        $client = DB::table('CLIENT')->where('email', 'prof.client@bivouak.test')->first();
        $partenaire = DB::table('PARTENAIRE')->where('email', 'prof.partenaire@bivouak.test')->first();

        if (! $client || ! $partenaire) {
            $this->command->error('Créez d\'abord les comptes prof.client et prof.partenaire.');
            return;
        }

        $dejaFait = DB::table('ANNONCE')
            ->where('id_partenaire', $partenaire->id_partenaire)
            ->where('titre', self::TITRE_REPERE)
            ->exists();
        if ($dejaFait) {
            $this->command->info('Données de base déjà présentes : seuls les compléments manquants sont ajoutés.');
        } else {
            $this->donneesDeBase($client, $partenaire);
        }

        $this->complements($client, $partenaire);
    }

    /** Annonces, réservations, avis, messages, réclamation et notification de départ. */
    private function donneesDeBase(object $client, object $partenaire): void
    {
        // Deux autres clients pour les demandes reçues par le partenaire du professeur
        $autresClients = DB::table('CLIENT')
            ->where('id_client', '<>', $client->id_client)
            ->where('statut_compte', 'actif')
            ->orderBy('id_client')
            ->limit(2)
            ->pluck('id_client')
            ->all();

        // 1. Deux annonces pour le partenaire du professeur
        $camping = $this->categorie('Camping');
        $randonnee = $this->categorie('Randonnée') ?? $camping;

        $annonce1 = $this->creerAnnonce($partenaire->id_partenaire, $camping, [
            'titre'       => self::TITRE_REPERE,
            'description' => 'Réchaud deux feux avec cartouche, popote 4 personnes, couverts et bouilloire. Idéal pour un bivouac de plusieurs jours.',
            'prix_jour'   => 35,
            'ville'       => 'Tétouan',
            'latitude'    => 35.5785,
            'longitude'   => -5.3684,
            'livraison_possible' => true,
            'zone_livraison'     => 'Tétouan, Martil, M\'diq',
            'tarif_livraison'    => 30,
        ]);
        $annonce2 = $this->creerAnnonce($partenaire->id_partenaire, $randonnee, [
            'titre'       => 'Paire de bâtons de randonnée télescopiques',
            'description' => 'Bâtons en aluminium réglables de 65 à 135 cm, poignées en liège, embouts pour roche et neige.',
            'prix_jour'   => 15,
            'ville'       => 'Chefchaouen',
            'latitude'    => 35.1688,
            'longitude'   => -5.2636,
            'livraison_possible' => false,
            'zone_livraison'     => null,
            'tarif_livraison'    => null,
        ]);
        $this->copierPhotos([$annonce1, $annonce2], $partenaire->id_partenaire);

        // 2. Option Premium sur la première annonce (affichée en page d'accueil)
        $this->essayer('Premium', fn () => DB::table('OPTION_PREMIUM')->insert([
            'id_annonce'  => $annonce1,
            'duree_jours' => 7,
            'date_debut'  => now()->toDateString(),
            'date_fin'    => now()->addDays(7)->toDateString(),
        ]));

        // 3. Réservations du client du professeur chez d'autres partenaires
        $autresAnnonces = DB::table('ANNONCE')
            ->where('statut', 'Active')
            ->where('id_partenaire', '<>', $partenaire->id_partenaire)
            ->orderByDesc('id_annonce')
            ->get();

        $terminee = $this->reserverDansLePasse($client->id_client, $autresAnnonces->first(), '2026-11-20', '2026-11-23');
        if ($terminee) {
            $this->evaluer($terminee, 5, 'Matériel propre et complet, partenaire très réactif. Je recommande.', 5);
        }
        $this->reserver($client->id_client, $autresAnnonces->get(1) ?? $autresAnnonces->first(), '2027-01-10', '2027-01-13', 'Confirmee');
        $this->reserver($client->id_client, $autresAnnonces->get(2) ?? $autresAnnonces->first(), '2027-02-05', '2027-02-07', 'En attente');

        // 4. Réservations reçues par le partenaire du professeur
        $clientA = $autresClients[0] ?? null;
        $clientB = $autresClients[1] ?? $clientA;
        if ($clientA) {
            $passee = $this->reserverDansLePasse($clientA, $this->annonce($annonce1), '2026-11-10', '2026-11-12');
            if ($passee) {
                $this->evaluer($passee, 4, 'Réchaud efficace, il manquait juste une cartouche de rechange.', 5);
            }
            $this->reserver($clientA, $this->annonce($annonce1), '2027-01-20', '2027-01-22', 'En attente');
            $this->reserver($clientB, $this->annonce($annonce2), '2027-01-05', '2027-01-08', 'Confirmee');
        }

        // 5. Messagerie
        if ($annonceDiscussion = $autresAnnonces->get(1) ?? $autresAnnonces->first()) {
            $this->conversation($client->id_client, $annonceDiscussion->id_annonce, [
                ['CLIENT', 'Bonjour, le matériel est-il disponible pour le week-end du 10 janvier ?', true],
                ['PARTENAIRE', 'Bonjour, oui, il est disponible. Je peux vous le remettre le vendredi soir.', true],
                ['CLIENT', 'Parfait, merci ! Je viens de faire la réservation.', false],
            ]);
        }
        if ($clientA) {
            $this->conversation($clientA, $annonce1, [
                ['CLIENT', 'Bonjour, la livraison à Martil est-elle possible pour le 20 janvier ?', true],
                ['CLIENT', 'Je viens d\'envoyer ma demande de réservation.', false],
            ]);
        }

        // 6. Une réclamation à traiter par l'administrateur
        $this->essayer('Réclamation', fn () => DB::table('RECLAMATION')->insert([
            'id_client'     => $client->id_client,
            'id_partenaire' => $autresAnnonces->first()->id_partenaire ?? null,
            'motif'         => 'Matériel incomplet',
            'description'   => 'Il manquait une sardine dans le sac de la tente à la remise du matériel.',
            'statut'        => 'Nouvelle',
        ]));

        // 7. Une notification pour le client du professeur
        $this->essayer('Notification', fn () => DB::table('NOTIFICATION')->insert([
            'id_client'  => $client->id_client,
            'id_annonce' => $annonce2,
            'type'       => 'nouvelle_annonce',
            'contenu'    => 'Nouvelle annonce : Paire de bâtons de randonnée télescopiques à Chefchaouen, 15,00 MAD / jour.',
        ]));

        $this->command->info('Données de démonstration créées.');
    }

    /**
     * Fonctionnalités ajoutées après la première version : factures PDF, signalements d'annonces et d'avis,
     * locations terminées sans avis (pour tester l'évaluation). Chaque élément n'est ajouté qu'une fois.
     */
    private function complements(object $client, object $partenaire): void
    {
        $annoncesProf = DB::table('ANNONCE')
            ->where('id_partenaire', $partenaire->id_partenaire)
            ->orderBy('id_annonce')
            ->get();
        $autresAnnonces = DB::table('ANNONCE')
            ->where('statut', 'Active')
            ->where('id_partenaire', '<>', $partenaire->id_partenaire)
            ->orderByDesc('id_annonce')
            ->get();
        $autresClients = DB::table('CLIENT')
            ->where('id_client', '<>', $client->id_client)
            ->where('statut_compte', 'actif')
            ->orderBy('id_client')
            ->limit(2)
            ->pluck('id_client')
            ->all();

        // 1. Une location terminée sans avis : le client du professeur peut laisser une évaluation
        if ($annonce = $autresAnnonces->get(1) ?? $autresAnnonces->first()) {
            $this->terminerSiAbsente($client->id_client, $annonce, '2026-12-01', '2026-12-03');
        }

        // 2. Une location terminée de ses bâtons, sans avis : le partenaire du professeur peut évaluer le client
        $clientB = $autresClients[1] ?? $autresClients[0] ?? null;
        if (($annonceBatons = $annoncesProf->get(1)) && $clientB) {
            $this->terminerSiAbsente($clientB, $annonceBatons, '2026-12-05', '2026-12-06');
        }

        // 3. Factures PDF de toutes les locations terminées (pages « Mes factures » et « Facture (PDF) »)
        $terminees = Reservation::query()
            ->where('statut', Reservation::STATUT_TERMINEE)
            ->where(fn ($requete) => $requete->where('id_client', $client->id_client)
                ->orWhereIn('id_annonce', $annoncesProf->pluck('id_annonce')))
            ->get();
        foreach ($terminees as $reservation) {
            $this->essayer('Facture', fn () => Factures::pourReservation($reservation));
        }

        // 4. Signalements d'annonces (page Modération de l'administrateur)
        if ($annonceSignalee = $autresAnnonces->first()) {
            $this->signalerAnnonce($annonceSignalee->id_annonce, $client->id_client, 'Information inexacte',
                'Le prix affiché ne correspond pas à celui indiqué dans la conversation.', 'Nouvelle');
        }
        if (($annonceRechaud = $annoncesProf->first()) && isset($autresClients[0])) {
            $this->signalerAnnonce($annonceRechaud->id_annonce, $autresClients[0], 'Autre',
                'Les photos ne montrent pas la cartouche de gaz.', 'En cours');
        }

        // 5. Signalements d'avis
        //    a) le partenaire du professeur signale l'avis laissé par un client sur son annonce
        $avisSurSonAnnonce = DB::table('EVALUATION_CLIENT as e')
            ->join('RESERVATION as r', 'r.id_reservation', '=', 'e.id_reservation')
            ->whereIn('r.id_annonce', $annoncesProf->pluck('id_annonce'))
            ->where('e.statut_publication', 'Publie')
            ->value('e.id_eval_client');
        if ($avisSurSonAnnonce) {
            $this->signalerAvis(['id_eval_client' => $avisSurSonAnnonce, 'id_partenaire' => $partenaire->id_partenaire],
                'Information inexacte', 'La cartouche de rechange était bien fournie dans le sac.');
        }
        //    b) le client du professeur signale l'avis publié sur lui par un partenaire
        $avisSurLeClient = DB::table('EVALUATION_PARTENAIRE as e')
            ->join('RESERVATION as r', 'r.id_reservation', '=', 'e.id_reservation')
            ->where('r.id_client', $client->id_client)
            ->where('e.statut_publication', 'Publie')
            ->value('e.id_eval_partenaire');
        if ($avisSurLeClient) {
            $this->signalerAvis(['id_eval_partenaire' => $avisSurLeClient, 'id_client' => $client->id_client],
                'Autre', 'Je souhaite préciser que le matériel a été rendu à l\'heure prévue.');
        }

        // 6. Options Premium actives : vitrine de l'accueil et compteur « Premium actives » de l'administrateur
        if ($annonceRechaud = $annoncesProf->first()) {
            $this->premiumSiAbsent($annonceRechaud->id_annonce, 30);
        }
        if ($annonceAutre = $autresAnnonces->get(2) ?? $autresAnnonces->last()) {
            $this->premiumSiAbsent($annonceAutre->id_annonce, 15);
        }

        $this->command->info('Compléments vérifiés : factures, signalements, locations à évaluer et Premium.');
    }

    /** Option Premium qui commence aujourd'hui, créée seulement si l'annonce n'en a pas déjà une en cours. */
    private function premiumSiAbsent(int $idAnnonce, int $dureeJours): void
    {
        $aujourdhui = now()->toDateString();
        $dejaActive = DB::table('OPTION_PREMIUM')
            ->where('id_annonce', $idAnnonce)
            ->where('date_debut', '<=', $aujourdhui)
            ->where('date_fin', '>=', $aujourdhui)
            ->exists();

        if (! $dejaActive) {
            $this->essayer('Premium', fn () => DB::table('OPTION_PREMIUM')->insert([
                'id_annonce'  => $idAnnonce,
                'duree_jours' => $dureeJours,
                'date_debut'  => $aujourdhui,
                'date_fin'    => now()->addDays($dureeJours)->toDateString(),
            ]));
        }
    }

    /** Location terminée dans le passé, créée seulement si elle n'existe pas déjà. */
    private function terminerSiAbsente(int $idClient, object $annonce, string $debut, string $fin): void
    {
        $existe = DB::table('RESERVATION')
            ->where('id_client', $idClient)
            ->where('id_annonce', $annonce->id_annonce)
            ->where('date_debut', $debut)
            ->exists();
        if (! $existe) {
            $this->reserverDansLePasse($idClient, $annonce, $debut, $fin);
        }
    }

    private function signalerAnnonce(int $idAnnonce, int $idClient, string $motif, string $description, string $statut): void
    {
        $existe = DB::table('SIGNALEMENT_ANNONCE')
            ->where('id_annonce', $idAnnonce)
            ->where('id_client', $idClient)
            ->exists();
        if (! $existe) {
            $this->essayer('Signalement d\'annonce', fn () => DB::table('SIGNALEMENT_ANNONCE')->insert([
                'id_annonce'  => $idAnnonce,
                'id_client'   => $idClient,
                'motif'       => $motif,
                'description' => $description,
                'statut'      => $statut,
            ]));
        }
    }

    /** $cible : l'avis signalé et l'auteur du signalement, ex. ['id_eval_client' => 3, 'id_partenaire' => 2]. */
    private function signalerAvis(array $cible, string $motif, string $description): void
    {
        if (! DB::table('SIGNALEMENT_AVIS')->where($cible)->exists()) {
            $this->essayer('Signalement d\'avis', fn () => DB::table('SIGNALEMENT_AVIS')->insert($cible + [
                'motif'       => $motif,
                'description' => $description,
                'statut'      => 'Nouvelle',
            ]));
        }
    }

    private function annonce(int $idAnnonce): ?object
    {
        return DB::table('ANNONCE')->where('id_annonce', $idAnnonce)->first();
    }

    private function categorie(string $libelle): ?int
    {
        return DB::table('CATEGORIE')->where('libelle', $libelle)->value('id_categorie');
    }

    private function creerAnnonce(int $idPartenaire, ?int $idCategorie, array $donnees): int
    {
        return DB::table('ANNONCE')->insertGetId($donnees + [
            'id_partenaire'    => $idPartenaire,
            'id_categorie'     => $idCategorie ?? DB::table('CATEGORIE')->min('id_categorie'),
            'date_debut_dispo' => now()->toDateString(),
            'date_fin_dispo'   => '2027-06-30',
            'statut'           => 'Active',
        ]);
    }

    /** Reprend une photo déjà en ligne (copie du fichier) pour que les annonces ne soient pas vides. */
    private function copierPhotos(array $annonces, int $idPartenaire): void
    {
        $sources = DB::table('PHOTO as ph')
            ->join('ANNONCE as a', 'a.id_annonce', '=', 'ph.id_annonce')
            ->where('a.id_partenaire', '<>', $idPartenaire)
            ->orderByDesc('ph.id_annonce')
            ->pluck('ph.url')
            ->filter(fn ($url) => Storage::disk('public')->exists($url))
            ->values();

        foreach ($annonces as $i => $idAnnonce) {
            $source = $sources->get($i);
            if (! $source) {
                continue;
            }
            $copie = 'annonces/demo-' . $idAnnonce . '-' . basename($source);
            Storage::disk('public')->copy($source, $copie);
            DB::table('PHOTO')->insert([
                'id_annonce'     => $idAnnonce,
                'num_photo'      => 1,
                'url'            => $copie,
                'est_principale' => true,
            ]);
        }
    }

    private function reserver(?int $idClient, ?object $annonce, string $debut, string $fin, string $statut): ?int
    {
        if (! $idClient || ! $annonce) {
            return null;
        }

        return $this->essayer("Réservation $statut", fn () => DB::table('RESERVATION')->insertGetId([
            'id_client'          => $idClient,
            'id_annonce'         => $annonce->id_annonce,
            'date_debut'         => $debut,
            'date_fin'           => $fin,
            'prix_jour_applique' => $annonce->prix_jour,
            'statut'             => $statut,
            'date_confirmation'  => $statut === 'Confirmee' ? now() : null,
        ]));
    }

    /**
     * Location terminée dans le passé : la période de disponibilité est élargie le temps de
     * l'insertion (RG10 vérifiée par le trigger), puis remise comme avant.
     */
    private function reserverDansLePasse(?int $idClient, ?object $annonce, string $debut, string $fin): ?int
    {
        if (! $idClient || ! $annonce) {
            return null;
        }

        $debutDispo = DB::table('ANNONCE')->where('id_annonce', $annonce->id_annonce)->value('date_debut_dispo');
        DB::table('ANNONCE')->where('id_annonce', $annonce->id_annonce)->update(['date_debut_dispo' => $debut]);

        try {
            return $this->reserver($idClient, $annonce, $debut, $fin, 'Terminee');
        } finally {
            DB::table('ANNONCE')->where('id_annonce', $annonce->id_annonce)->update(['date_debut_dispo' => $debutDispo]);
        }
    }

    private function evaluer(int $idReservation, int $noteObjet, string $commentaire, int $noteClient): void
    {
        $this->essayer('Évaluation du client', fn () => DB::table('EVALUATION_CLIENT')->insert([
            'id_reservation'     => $idReservation,
            'note_objet'         => $noteObjet,
            'note_partenaire'    => 5,
            'commentaire'        => $commentaire,
            'statut_publication' => 'Publie',
            'date_publication'   => now(),
        ]));
        $this->essayer('Évaluation du partenaire', fn () => DB::table('EVALUATION_PARTENAIRE')->insert([
            'id_reservation'     => $idReservation,
            'note_client'        => $noteClient,
            'commentaire'        => 'Client ponctuel, matériel rendu propre.',
            'statut_publication' => 'Publie',
            'date_publication'   => now(),
        ]));
    }

    private function conversation(int $idClient, int $idAnnonce, array $messages): void
    {
        $this->essayer('Conversation', function () use ($idClient, $idAnnonce, $messages) {
            $idConversation = DB::table('CONVERSATION')->insertGetId([
                'id_client'  => $idClient,
                'id_annonce' => $idAnnonce,
            ]);
            foreach ($messages as $i => [$expediteur, $contenu, $lu]) {
                DB::table('MESSAGE')->insert([
                    'id_conversation' => $idConversation,
                    'num_message'     => $i + 1,
                    'contenu'         => $contenu,
                    'expediteur_type' => $expediteur,
                    'lu'              => $lu,
                ]);
            }
        });
    }

    /** Une étape refusée par une règle de la base est signalée sans arrêter le reste. */
    private function essayer(string $etape, callable $action): mixed
    {
        try {
            return $action();
        } catch (Throwable $e) {
            $this->command->warn("$etape ignorée : " . $e->getMessage());
            return null;
        }
    }
}

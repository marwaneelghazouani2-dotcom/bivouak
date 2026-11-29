# Répartition des tâches — Bivouak (Laravel)

**Principe : chacun fait un peu de tout.** Chaque membre prend des fonctionnalités complètes
et les réalise de la base de données jusqu'au test : SQL → modèle Eloquent → route → contrôleur →
vue Blade → JavaScript AJAX → tests → sécurité. Chacun est aussi **référent** d'un thème de sécurité
(il relit ce point dans toutes les PR) et **testeur croisé** d'un camarade.

Chaque fichier a un seul propriétaire, écrit en en-tête (`Propriétaire : …`).
On ne modifie que ses propres fichiers, sur sa propre branche.

| Membre | Branche | Fonctionnalités | Référent sécurité | Teste |
|---|---|---|---|---|
| **Marouane** | `feature/marouane` | Messagerie (CU5), transmission des informations du client (CU14), notifications (CU7, CU17), socle Laravel, Docker, mise en ligne, rapport | Injections SQL et secrets  | Taha |
| **Lina** | `feature/lina` | Accueil, recherche, carte et fiche d'une annonce (CU1) ; favoris (BF-15) ; tableau de bord et profil du partenaire (BF-26) ; charte graphique | XSS  | Marouane |
| **Lamiae** | `feature/lamiae` | Administration (CU18 à CU21) ; évaluations, relances et publication des avis (CU6, CU12, CU15, CU16) ; factures (BF-48) | CSRF et rôles  | Lina |
| **Ilyass** | `feature/ilyass` | Inscription, connexion et double authentification (CU2, CU3) ; réservation et statuts (CU4) ; rappels (BF-47) | Authentification et sessions  | Lamiae |
| **Taha** | `feature/taha` | Annonces : création, modification, archivage (CU8, CU9) ; premium (CU10) ; demandes (CU13) ; disponibilités (BF-30) ; fiche client (CU11) | Envoi de photos (validation image, taille, nom aléatoire) et accès aux ressources  | Ilyass |

## Marouane — Chef de projet

**Fonctionnalités :** Messagerie (CU5), transmission des informations du client (CU14), notifications (CU7, CU17), socle Laravel, Docker, mise en ligne, rapport.

**Sécurité (référent) :** Injections SQL et secrets : Eloquent ou requêtes liées uniquement, jamais de DB::raw avec une saisie ; .env jamais poussé ; journal des emails.

**Teste :** la partie de Taha.

### Base de données

- `database/sql/05_marouane_messagerie.sql`

### Back-end

- `app/Console/Commands/NotifierClients.php`
- `app/Console/Commands/TransmettreInfosClient.php`
- `app/Http/Controllers/Client/MessagerieController.php`
- `app/Http/Controllers/Client/NotificationController.php`
- `app/Http/Controllers/Partenaire/MessagerieController.php`
- `app/Mail/InfosClientMail.php`
- `app/Mail/NotificationAnnonceMail.php`
- `app/Models/Conversation.php`
- `app/Models/JournalEmail.php`
- `app/Models/Message.php`
- `app/Models/Notification.php`
- `routes/console.php`
- `routes/marouane.php`
- `routes/web.php`

### Front-end

- `public/js/ajax.js`
- `public/js/messagerie.js`
- `resources/views/client/messagerie.blade.php`
- `resources/views/client/notifications.blade.php`
- `resources/views/emails/infos-client.blade.php`
- `resources/views/emails/notification-annonce.blade.php`
- `resources/views/partenaire/messagerie.blade.php`

### Tests

- `tests/Feature/Marouane/PingTest.php`
- `docs/tests-fonctionnels/marouane.md`

### Socle commun et livraison

- `bootstrap/app.php`
- `routes/web.php`
- `routes/console.php`
- `public/js/ajax.js`
- `docker-compose.yml`
- `docker/php/*`
- `.env.example`
- `phpunit.xml`
- `README.md`
- `CONTRIBUTING.md`
- `docs/*`


## Lina — Front-end et back-end

**Fonctionnalités :** Accueil, recherche, carte et fiche d'une annonce (CU1) ; favoris (BF-15) ; tableau de bord et profil du partenaire (BF-26) ; charte graphique.

**Sécurité (référent) :** XSS : {{ }} partout dans Blade, jamais {!! !!} avec une saisie, jamais innerHTML avec des données ; adresse exacte jamais envoyée au navigateur (RG24).

**Teste :** la partie de Marouane.

### Base de données

- `database/sql/07_lina_public.sql`

### Back-end

- `app/Http/Controllers/Client/FavoriController.php`
- `app/Http/Controllers/Partenaire/ProfilController.php`
- `app/Http/Controllers/Partenaire/TableauBordController.php`
- `app/Http/Controllers/Visiteur/AccueilController.php`
- `app/Http/Controllers/Visiteur/AnnonceController.php`
- `app/Http/Controllers/Visiteur/RechercheController.php`
- `app/Models/Favori.php`
- `app/Services/Carte.php`
- `routes/lina.php`

### Front-end

- `public/css/style.css`
- `public/js/app.js`
- `public/js/carte.js`
- `public/js/favoris.js`
- `public/js/recherche.js`
- `resources/views/client/favoris.blade.php`
- `resources/views/errors/404.blade.php`
- `resources/views/layouts/app.blade.php`
- `resources/views/partenaire/profil.blade.php`
- `resources/views/partenaire/tableau-bord.blade.php`
- `resources/views/partials/footer.blade.php`
- `resources/views/partials/header.blade.php`
- `resources/views/visiteur/accueil.blade.php`
- `resources/views/visiteur/annonce.blade.php`
- `resources/views/visiteur/recherche.blade.php`

### Tests

- `tests/Feature/Lina/PagesPubliquesTest.php`
- `docs/tests-fonctionnels/lina.md`


## Lamiae — Front-end et back-end

**Fonctionnalités :** Administration (CU18 à CU21) ; évaluations, relances et publication des avis (CU6, CU12, CU15, CU16) ; factures (BF-48).

**Sécurité (référent) :** CSRF et rôles : @csrf dans chaque formulaire, middleware auth:admin sur tout l'espace admin (RG12), vérification du propriétaire des ressources.

**Teste :** la partie de Lina.

### Base de données

- `database/sql/02_lamiae_administration.sql`
- `database/sql/06_lamiae_evaluations.sql`

### Back-end

- `app/Console/Commands/EnvoyerFormulairesEvaluation.php`
- `app/Console/Commands/GenererFactures.php`
- `app/Console/Commands/PublierAvis.php`
- `app/Http/Controllers/Admin/CategorieController.php`
- `app/Http/Controllers/Admin/ModerationController.php`
- `app/Http/Controllers/Admin/ReclamationController.php`
- `app/Http/Controllers/Admin/TableauBordController.php`
- `app/Http/Controllers/Admin/UtilisateurController.php`
- `app/Http/Controllers/Client/EvaluationController.php`
- `app/Http/Controllers/Partenaire/EvaluationClientController.php`
- `app/Mail/FormulaireEvaluationMail.php`
- `app/Mail/RelanceEvaluationMail.php`
- `app/Models/ActionModeration.php`
- `app/Models/Categorie.php`
- `app/Models/EvaluationClient.php`
- `app/Models/EvaluationPartenaire.php`
- `app/Models/Facture.php`
- `routes/lamiae.php`

### Front-end

- `public/css/espaces.css`
- `public/js/admin.js`
- `public/js/evaluation.js`
- `resources/views/admin/categories.blade.php`
- `resources/views/admin/moderation.blade.php`
- `resources/views/admin/reclamations.blade.php`
- `resources/views/admin/tableau-bord.blade.php`
- `resources/views/admin/utilisateurs.blade.php`
- `resources/views/client/evaluation.blade.php`
- `resources/views/emails/formulaire-evaluation.blade.php`
- `resources/views/emails/relance-evaluation.blade.php`

### Tests

- `tests/Feature/Lamiae/AccesAdminTest.php`
- `docs/tests-fonctionnels/lamiae.md`


## Ilyass — Front-end et back-end

**Fonctionnalités :** Inscription, connexion et double authentification (CU2, CU3) ; réservation et statuts (CU4) ; rappels (BF-47).

**Sécurité (référent) :** Authentification et sessions : Hash::make, code 2FA à usage unique et expirant, session régénérée à la connexion, comptes bloqués refusés (RG3), limitation des tentatives.

**Teste :** la partie de Lamiae.

### Base de données

- `database/sql/01_ilyass_comptes.sql`
- `database/sql/04_ilyass_reservations.sql`

### Back-end

- `app/Console/Commands/EnvoyerRappels.php`
- `app/Console/Commands/MettreAJourStatuts.php`
- `app/Http/Controllers/Auth/ConnexionController.php`
- `app/Http/Controllers/Auth/InscriptionController.php`
- `app/Http/Controllers/Client/ReservationController.php`
- `app/Mail/CodeConnexionMail.php`
- `app/Models/Administrateur.php`
- `app/Models/Client.php`
- `app/Models/Partenaire.php`
- `app/Models/Reservation.php`
- `app/Services/DeuxFacteurs.php`
- `config/auth.php`
- `routes/ilyass.php`

### Front-end

- `public/js/reservation.js`
- `resources/views/auth/connexion.blade.php`
- `resources/views/auth/inscription.blade.php`
- `resources/views/auth/verification.blade.php`
- `resources/views/client/reservations.blade.php`
- `resources/views/emails/code-connexion.blade.php`

### Tests

- `tests/Feature/Ilyass/ConnexionTest.php`
- `docs/tests-fonctionnels/ilyass.md`


## Taha — Front-end et back-end

**Fonctionnalités :** Annonces : création, modification, archivage (CU8, CU9) ; premium (CU10) ; demandes (CU13) ; disponibilités (BF-30) ; fiche client (CU11).

**Sécurité (référent) :** Envoi de photos (validation image, taille, nom aléatoire) et accès aux ressources : un partenaire ne voit et ne modifie que ses annonces et ses demandes.

**Teste :** la partie de Ilyass.

### Base de données

- `database/sql/03_taha_annonces.sql`

### Back-end

- `app/Console/Commands/ExpirerPremium.php`
- `app/Http/Controllers/Partenaire/AnnonceController.php`
- `app/Http/Controllers/Partenaire/DemandeController.php`
- `app/Http/Controllers/Partenaire/DisponibiliteController.php`
- `app/Http/Controllers/Partenaire/FicheClientController.php`
- `app/Http/Controllers/Partenaire/PremiumController.php`
- `app/Models/Annonce.php`
- `app/Models/OptionPremium.php`
- `app/Models/PeriodeIndisponible.php`
- `app/Models/Photo.php`
- `routes/taha.php`

### Front-end

- `public/js/partenaire-annonces.js`
- `public/js/partenaire-demandes.js`
- `resources/views/partenaire/annonces/formulaire.blade.php`
- `resources/views/partenaire/annonces/index.blade.php`
- `resources/views/partenaire/demandes.blade.php`
- `resources/views/partenaire/disponibilites.blade.php`
- `resources/views/partenaire/fiche-client.blade.php`

### Tests

- `tests/Feature/Taha/AccesPartenaireTest.php`
- `docs/tests-fonctionnels/taha.md`


## Fichiers partagés

Aucun fichier n'est partagé. Les seuls points de contact :

- `routes/web.php` ne fait qu'inclure les 5 fichiers de routes : il ne change plus ;
- `resources/views/layouts/app.blade.php` (Lina) : chaque page ajoute ses scripts avec `@push('scripts')` sans le modifier ;
- `public/css/style.css` (Lina) : les autres utilisent ses variables (`var(--vert)`…) dans `espaces.css` ou leurs vues ;
- `config/auth.php` (Ilyass) : les gardes `client`, `partenaire`, `admin` sont déjà prêtes.

Besoin d'un changement dans le fichier d'un autre ? Le demander sur Slack, c'est lui qui le fait.

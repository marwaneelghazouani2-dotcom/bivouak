# Répartition équilibrée – une branche et des fichiers par personne

Chaque membre a **une seule branche** et **ses propres fichiers**. Aucun fichier n'appartient à deux personnes. Lire le code des autres est permis ; le modifier, non : on demande sur Slack. Un fichier que l'on **crée** dans ses dossiers nous appartient.

## Charge de travail

La charge est estimée en points (1 = une petite tâche d'environ une demi-journée, 3 = une grosse fonctionnalité). Elle compte la difficulté, pas le nombre de fichiers : les fichiers de configuration de Marouane bougent peu, alors qu'un contrôleur de réservation demande beaucoup de travail.

| Membre | Branche | Rôle | Charge |
| --- | --- | --- | --- |
| Marouane | `feature/agent-messagerie` | Chef de projet · agent, messagerie et évaluations côté serveur, Docker, mise en ligne, rapport | ≈ 11 |
| Lina | `feature/espace-public` | Front-end · charte, espace public, carte, pages de connexion, interface de messagerie | ≈ 11 |
| Lamiae | `feature/espaces` | Front-end · espaces client, partenaire et admin + favoris, notifications et factures (complets) | ≈ 11 |
| Ilyass | `feature/comptes-reservations` | Back-end · comptes, 2FA, réservations, demandes, disponibilités | ≈ 11 |
| Taha | `feature/annonces-admin` | Back-end · annonces, premium, recherche, administration, tests et sécurité | ≈ 11,5 |

Changements par rapport à la première répartition :
- **Lina** prend les pages de connexion et d'inscription, ainsi que l'interface de la messagerie (avant : Lamiae).
- **Lamiae** prend les notifications (CU7) et les factures (BF-48) **de bout en bout**, du contrôleur à la vue (avant : Marouane).
- **Marouane** garde l'agent, la messagerie et les évaluations côté serveur, plus la coordination, Docker, la mise en ligne et le rapport.

## Marouane – `feature/agent-messagerie`

```
# Cœur MVC (figé : à modifier seulement après discussion)
app/bootstrap.php
app/Core/Auth.php        app/Core/Controller.php   app/Core/Csrf.php
app/Core/Database.php    app/Core/Env.php          app/Core/ErrorController.php
app/Core/Model.php       app/Core/Router.php       app/Core/helpers.php
public/index.php         public/.htaccess          public/assets/js/ajax.js
config/config.php

# Agent (CU14 à CU16, BF-47)
app/Agent/Tache.php
app/Agent/TransmissionInfosClient.php
app/Agent/FormulairesEvaluation.php
app/Agent/PublicationCommentaires.php
app/Agent/RappelsLocation.php
app/Services/Mailer.php
app/Models/JournalEmail.php
bin/agent.php
app/Views/emails/infos-client.php
app/Views/emails/formulaire-evaluation.php
app/Views/emails/relance-evaluation.php

# Messagerie (CU5) et évaluations (CU6, CU12), côté serveur
app/Controllers/Client/MessagerieController.php
app/Controllers/Partenaire/MessagerieController.php
app/Controllers/Client/EvaluationController.php
app/Controllers/Partenaire/EvaluationClientController.php
app/Models/Conversation.php
app/Models/Message.php
app/Models/EvaluationClient.php
app/Models/EvaluationPartenaire.php
config/routes/agent-messagerie.php
database/04_agent_messagerie.sql

# Docker, documentation, mise en ligne
docker-compose.yml   docker/php/Dockerfile   docker/php/php.ini   docker/php/vhost.conf
.env.example   .gitignore   .editorconfig
README.md   CONTRIBUTING.md   docs/*
```

## Lina – `feature/espace-public`

```
# Charte et gabarit
app/Views/layouts/main.php
app/Views/partials/header.php
app/Views/partials/footer.php
app/Views/errors/404.php
public/assets/css/style.css
public/assets/js/app.js

# Espace public (CU1, BF-01 à BF-08)
app/Controllers/Visiteur/AccueilController.php
app/Views/visiteur/accueil/index.php
app/Views/visiteur/recherche/index.php
app/Views/visiteur/annonce/afficher.php
public/assets/js/recherche.js
public/assets/js/carte.js
config/routes/public.php

# Pages de connexion et d'inscription (CU2, CU3)
app/Views/auth/inscription/formulaire.php
app/Views/auth/connexion/formulaire.php
app/Views/auth/connexion/verification.php

# Interface de la messagerie (CU5)
app/Views/client/messagerie/index.php
app/Views/partenaire/messagerie/index.php
public/assets/js/messagerie.js
```

## Lamiae – `feature/espaces`

```
# Espace client (interfaces)
app/Views/client/reservations/index.php
app/Views/client/evaluations/formulaire.php
app/Views/client/notifications/index.php
app/Views/client/favoris/index.php
public/assets/js/reservation.js
public/assets/js/evaluation.js

# Espace partenaire (interfaces)
app/Controllers/Partenaire/TableauBordController.php
app/Controllers/Partenaire/ProfilController.php
app/Views/partenaire/tableau-bord/index.php
app/Views/partenaire/annonces/index.php
app/Views/partenaire/annonces/formulaire.php
app/Views/partenaire/demandes/index.php
app/Views/partenaire/fiche-client/afficher.php
app/Views/partenaire/disponibilites/index.php
app/Views/partenaire/profil/afficher.php
public/assets/js/partenaire.js

# Espace administration (interfaces)
app/Views/admin/tableau-bord/index.php
app/Views/admin/categories/index.php
app/Views/admin/utilisateurs/index.php
app/Views/admin/moderation/index.php
app/Views/admin/reclamations/index.php
public/assets/js/admin.js
public/assets/css/espaces.css

# Favoris (BF-15), notifications (CU7, CU17) et factures (BF-48), de bout en bout
app/Controllers/Client/FavoriController.php
app/Controllers/Client/NotificationController.php
app/Models/Favori.php
app/Models/Notification.php
app/Models/Facture.php
app/Agent/NotificationClients.php
app/Agent/FacturesPdf.php
app/Views/emails/notification-annonce.php
config/routes/espaces.php
database/05_favoris_notifications_factures.sql
```

## Ilyass – `feature/comptes-reservations`

```
# Comptes et 2FA (CU2, CU3)
app/Controllers/Auth/InscriptionController.php
app/Controllers/Auth/ConnexionController.php
app/Models/Client.php
app/Models/Partenaire.php
app/Models/Administrateur.php
app/Services/DeuxFacteurs.php
app/Views/emails/code-2fa.php
database/01_comptes.sql

# Réservations (CU4, CU11, CU13, BF-30)
app/Controllers/Client/ReservationController.php
app/Controllers/Partenaire/DemandeController.php
app/Controllers/Partenaire/FicheClientController.php
app/Controllers/Partenaire/DisponibiliteController.php
app/Models/Reservation.php
app/Models/PeriodeIndisponible.php
app/Agent/MiseAJourStatuts.php
config/routes/comptes-reservations.php
database/03_reservations.sql
```

## Taha – `feature/annonces-admin`

```
# Annonces et premium (CU8, CU9, CU10)
app/Controllers/Partenaire/AnnonceController.php
app/Controllers/Partenaire/PremiumController.php
app/Models/Annonce.php
app/Models/Photo.php
app/Models/OptionPremium.php
app/Agent/ExpirationPremium.php

# Recherche et carte, côté serveur (CU1)
app/Controllers/Visiteur/RechercheController.php
app/Controllers/Visiteur/AnnonceController.php
app/Services/Carte.php

# Administration (CU18 à CU21)
app/Controllers/Admin/TableauBordController.php
app/Controllers/Admin/CategorieController.php
app/Controllers/Admin/UtilisateurController.php
app/Controllers/Admin/ModerationController.php
app/Controllers/Admin/ReclamationController.php
app/Models/Categorie.php
app/Models/ActionModeration.php

config/routes/annonces-admin.php
database/02_annonces.sql

# Tests et sécurité
tests/*
```

## Binômes front / back

Chaque interface dépend d'un contrôleur tenu par quelqu'un d'autre. Les deux personnes se mettent d'accord **avant de coder** sur les variables envoyées à la vue et sur le format JSON des routes `/api/`.

| Interface | Front | Back |
| --- | --- | --- |
| Accueil, recherche, carte, fiche annonce | Lina | Taha |
| Connexion, inscription, 2FA | Lina | Ilyass |
| Messagerie | Lina | Marouane |
| Réservations, demandes, fiche client, disponibilités | Lamiae | Ilyass |
| Annonces du partenaire, premium, administration | Lamiae | Taha |
| Évaluations | Lamiae | Marouane |
| Favoris, notifications, factures | Lamiae | Lamiae |

Relecture des pull requests : Ilyass ↔ Taha (back-end), Lina ↔ Lamiae (front-end), Marouane pour l'agent et la fusion.

## Ordre de travail

| Période | Marouane | Lina | Lamiae | Ilyass | Taha |
| --- | --- | --- | --- | --- | --- |
| **Jour 1 (28 nov.)** | Base importée, Docker prêt pour tous | Charte, gabarit, header et footer | Gabarit des espaces (`espaces.css`) | Modèles Client, Partenaire, Administrateur | Modèles Annonce, Categorie, Photo |
| **Alpha (→ 4 déc.)** | Mailer + Mailpit, journal des emails | Accueil, recherche, pages de connexion | Espace partenaire, formulaire d'annonce | Inscription, connexion, 2FA | Création et modification d'annonces, API de recherche |
| **Bêta (→ 11 déc.)** | Messagerie, évaluations, tâches de l'agent | Carte, fiche annonce, interface de messagerie | Espace client, admin, favoris, notifications | Réservations, demandes, fiche client, disponibilités | Premium, archivage, administration |
| **Finale (→ 16 déc.)** | Mise en ligne, rapport | Responsive, finitions | Factures, finitions | Corrections | Tests de tous les CU, revue sécurité |

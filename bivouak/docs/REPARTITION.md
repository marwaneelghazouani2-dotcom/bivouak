# Répartition – une branche et des fichiers par personne

Chaque membre a **une seule branche** et **ses propres fichiers**. Aucun fichier n'appartient à deux personnes. Lire le code des autres est permis ; le modifier, non : on demande sur Slack.

## Marouane – chef de projet · `feature/agent-messagerie`

Messagerie (CU5), évaluations (CU6, CU12), notifications (CU7), agent (CU14 à CU17, BF-47, BF-48), Docker et documentation.

```
app/Agent/TransmissionInfosClient.php     app/Agent/FormulairesEvaluation.php
app/Agent/PublicationCommentaires.php     app/Agent/NotificationClients.php
app/Agent/RappelsLocation.php             app/Agent/FacturesPdf.php
app/Agent/Tache.php                       bin/agent.php
app/Controllers/Client/MessagerieController.php
app/Controllers/Partenaire/MessagerieController.php
app/Controllers/Client/EvaluationController.php
app/Controllers/Partenaire/EvaluationClientController.php
app/Controllers/Client/NotificationController.php
app/Models/Conversation.php   app/Models/Message.php   app/Models/Notification.php
app/Models/EvaluationClient.php   app/Models/EvaluationPartenaire.php
app/Models/Facture.php   app/Models/JournalEmail.php
app/Services/Mailer.php
app/Views/emails/* (sauf code-2fa.php)
config/routes/agent-messagerie.php
database/04_agent_messagerie.sql
app/bootstrap.php   app/Core/*   config/config.php   public/index.php   public/.htaccess   public/assets/js/ajax.js
docker/*   docker-compose.yml   .env.example   .gitignore   .editorconfig   README.md   CONTRIBUTING.md   docs/*
```

## Lina – front-end · `feature/espace-public`

Charte graphique, accueil, recherche et carte, fiche d'une annonce (CU1, BF-01 à BF-08, côté interface).

```
app/Controllers/Visiteur/AccueilController.php
app/Views/layouts/main.php   app/Views/partials/*   app/Views/errors/*
app/Views/visiteur/accueil/index.php
app/Views/visiteur/recherche/index.php
app/Views/visiteur/annonce/afficher.php
public/assets/css/style.css
public/assets/js/app.js   public/assets/js/recherche.js   public/assets/js/carte.js
public/assets/img/*
config/routes/public.php
```

## Lamiae – front-end · `feature/espaces`

Toutes les interfaces des espaces client, partenaire et administration, les formulaires et la messagerie (côté interface), les favoris (BF-15).

```
app/Views/auth/*
app/Views/client/*
app/Views/partenaire/*
app/Views/admin/*
app/Controllers/Client/FavoriController.php
app/Controllers/Partenaire/TableauBordController.php
app/Controllers/Partenaire/ProfilController.php
app/Models/Favori.php
public/assets/css/espaces.css
public/assets/js/reservation.js   public/assets/js/messagerie.js   public/assets/js/evaluation.js
public/assets/js/partenaire.js    public/assets/js/admin.js
config/routes/espaces.php
database/05_favoris.sql
```

## Ilyass – back-end · `feature/comptes-reservations`

Inscription, connexion et 2FA (CU2, CU3), réservations (CU4), demandes (CU13), fiche client (CU11), disponibilités (BF-30), statuts automatiques des réservations.

```
app/Controllers/Auth/InscriptionController.php
app/Controllers/Auth/ConnexionController.php
app/Controllers/Client/ReservationController.php
app/Controllers/Partenaire/DemandeController.php
app/Controllers/Partenaire/FicheClientController.php
app/Controllers/Partenaire/DisponibiliteController.php
app/Models/Client.php   app/Models/Partenaire.php   app/Models/Administrateur.php
app/Models/Reservation.php   app/Models/PeriodeIndisponible.php
app/Services/DeuxFacteurs.php
app/Agent/MiseAJourStatuts.php
app/Views/emails/code-2fa.php
config/routes/comptes-reservations.php
database/01_comptes.sql   database/03_reservations.sql
```

## Taha El Mouadan – back-end, tests et sécurité · `feature/annonces-admin`

Annonces (CU8, CU9), premium (CU10), recherche et carte côté serveur (CU1), administration (CU18 à CU21), tests, relecture sécurité.

```
app/Controllers/Visiteur/RechercheController.php
app/Controllers/Visiteur/AnnonceController.php
app/Controllers/Partenaire/AnnonceController.php
app/Controllers/Partenaire/PremiumController.php
app/Controllers/Admin/*
app/Models/Annonce.php   app/Models/Photo.php   app/Models/Categorie.php
app/Models/OptionPremium.php   app/Models/ActionModeration.php
app/Services/Carte.php
app/Agent/ExpirationPremium.php
config/routes/annonces-admin.php
database/02_annonces.sql
tests/*
```

## Comment les fichiers s'emboîtent sans se toucher

- **Routes** : chacun a son fichier dans `config/routes/`, assemblés automatiquement par `public/index.php`.
- **Base de données** : un fichier SQL par membre, exécutés dans l'ordre 01 → 05. Une clé étrangère ne vise qu'une table d'un fichier précédent : `ANNONCE` (02, Taha El Mouadan) référence `PARTENAIRE` (01, Ilyass). Les données de démonstration (INSERT) s'ajoutent à la fin de son propre fichier.
- **CSS et JavaScript** : le gabarit (Lina) charge les fichiers que chaque vue déclare en première ligne :
  `<?php $styles = ['espaces.css']; $scripts = ['reservation.js']; ?>`
- **Interface et serveur** : la vue appartient au front-end, le contrôleur au back-end. Ils se mettent d'accord sur les variables passées à la vue et sur le **format JSON** de chaque route `/api/` avant de coder. Exemple pour `GET /api/annonces` : `[{ "id": 1, "titre": "...", "prix_jour": 80, "ville": "Marrakech", "lat": 31.63, "lng": -8.01, "note": 4.9, "photo": "...", "proprietaire": { "surnom": "...", "note": 4.8 } }]`.
- **Utiliser le code d'un autre** (appeler `Mailer`, lire le modèle `Annonce`) est autorisé ; le modifier, non.

## Ordre de travail

| Période | Marouane | Lina | Lamiae | Ilyass | Taha El Mouadan |
| --- | --- | --- | --- | --- | --- |
| **Jour 1 (28 nov.)** | Base importée, Docker prêt pour tous | Charte, gabarit, header et footer | Formulaires inscription et connexion | Modèles Client, Partenaire, Administrateur | Modèles Annonce, Categorie, Photo |
| **Alpha (→ 4 déc.)** | Mailer + Mailpit, tables de l'agent | Accueil, page de recherche (données fictives) | Espace partenaire, formulaire d'annonce | Inscription, connexion, 2FA | Création et modification d'annonces, API de recherche |
| **Bêta (→ 11 déc.)** | Messagerie, évaluations, notifications, tâches de l'agent | Carte Leaflet, fiche annonce | Espace client, messagerie, admin, favoris | Réservations, demandes, fiche client, disponibilités | Premium, archivage, administration |
| **Finale (→ 16 déc.)** | Mise en ligne, rapport | Responsive, finitions | Finitions des espaces | Corrections | Tests de tous les CU, revue sécurité |

Fusions dans `develop` au moins 2 fois par semaine, par pull request (voir [CONTRIBUTING.md](../CONTRIBUTING.md)).

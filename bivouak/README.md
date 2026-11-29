# Bivouak

Application web de location de matériel de camping entre particuliers.
Projet Programmation Web Avancée – École Centrale Casablanca, 2026.

- Architecture **MVC en PHP orienté objet** (PDO), organisée selon les **4 espaces** et les **acteurs** du cahier des charges (`docs/cahier-des-charges.pdf`).
- **AJAX** (XMLHttpRequest + JSON) pour la recherche, la carte, les réservations, la messagerie et les actions des espaces.
- **Docker** pour que les 5 membres aient exactement le même environnement.

## Équipe

| Membre | Rôle | Domaines principaux |
| --- | --- | --- |
| Marouane El Ghazouani | Chef de projet | Agent, messagerie et évaluations (serveur), Docker, hébergement, rapport |
| Lina Belcadi | Front-end | Charte, espace public, carte, pages de connexion, interface de messagerie |
| Lamiae Aharram | Front-end | Espaces client, partenaire, admin ; favoris, notifications, factures |
| Ilyass Cherradi | Back-end | Comptes, 2FA, réservations, demandes, disponibilités |
| Taha | Back-end · Tests et sécurité | Annonces, premium, recherche, administration, tests |

## Démarrage avec Docker (recommandé)

Prérequis : [Docker Desktop](https://www.docker.com/products/docker-desktop/) et Git.

```bash
git clone https://github.com/<compte>/bivouak.git
cd bivouak
cp .env.example .env          # Windows : copy .env.example .env
docker compose up -d --build
```

| Service | Adresse | Rôle |
| --- | --- | --- |
| Application | http://localhost:8080 | Le site Bivouak |
| phpMyAdmin | http://localhost:8081 | Base de données (serveur `db`, utilisateur et mot de passe du `.env`) |
| Mailpit | http://localhost:8025 | Boîte de réception de test : tous les emails de l'agent y arrivent |
| MariaDB | `localhost:3307` | Accès depuis un client SQL externe |
| Agent | (pas d'interface) | Lance `bin/agent.php` toutes les heures |

Commandes utiles :

```bash
docker compose logs -f app            # journaux du site
docker compose exec app php bin/agent.php   # lancer l'agent à la main
docker compose down                   # arrêter
docker compose down -v                # arrêter ET effacer la base (recharge database/*.sql au prochain démarrage)
```

Les fichiers `database/01_…sql` à `05_…sql` sont exécutés dans l'ordre, **uniquement à la création** de la base. Après une modification, faites `docker compose down -v` puis `docker compose up -d`.

## Démarrage sans Docker (XAMPP / Laragon)

1. Cloner le dépôt dans `htdocs` (XAMPP) ou `www` (Laragon).
2. `cp .env.example .env`, puis mettre `DB_HOST=localhost`, `DB_USER=root`, `DB_PASSWORD=` (vide).
3. Dans phpMyAdmin : créer la base `bivouak`, importer les fichiers de `database/` dans l'ordre (01 à 05).
4. Ouvrir `http://localhost/bivouak/public/` (ou `php -S localhost:8080 -t public`).

Vérification : sur la page d'accueil, « Tester l'AJAX » doit afficher « MVC + AJAX opérationnels ».

## Organisation selon le cahier des charges

Chaque contrôleur indique en en-tête ses **CU**, **BF**, **RG** et son **responsable**. Les pages pas encore codées affichent leur référence ; les appels AJAX pas encore codés répondent `501 Non implémenté`.

| Espace (section 4) | Contrôleurs `app/Controllers/…` | Vues `app/Views/…` | Cas d'utilisation |
| --- | --- | --- | --- |
| Visiteur (public) | `Visiteur/` Accueil, Recherche, Annonce | `visiteur/` | CU1 · BF-01 à BF-08 |
| Comptes | `Auth/` Inscription, Connexion | `auth/` | CU2, CU3 · BF-03, BF-04, BF-50 |
| Client | `Client/` Reservation, Messagerie, Evaluation, Notification, Favori | `client/` | CU4 à CU7 · BF-09 à BF-15 |
| Partenaire | `Partenaire/` TableauBord, Annonce, Premium, Demande, FicheClient, EvaluationClient, Messagerie, Disponibilite, Profil | `partenaire/` | CU8 à CU13 · BF-20 à BF-31 |
| Administration | `Admin/` TableauBord, Categorie, Utilisateur, Moderation, Reclamation | `admin/` | CU18 à CU21 · BF-50 à BF-55 |
| Agent spécialisé | `app/Agent/` (tâches lancées par `bin/agent.php`) | `emails/` | CU14 à CU17 · BF-40 à BF-48 |

**Base de données** : 18 tables (MCD/MLD validé) réparties dans `database/01` à `05`, avec des **triggers** qui contrôlent les règles (RG8, RG9, RG10, RG13, évaluations après location) et des **vues** pour les données calculées :

| Vue | Contenu |
| --- | --- |
| `V_ANNONCE_VISIBLE` | Annonces actives d'un partenaire non bloqué : à utiliser pour la recherche et la carte (RG3, RG6) |
| `V_ANNONCE_PREMIUM_ACTIVE` | Annonces premium du moment : page d'accueil (BF-02) |
| `V_RESERVATION_MONTANT` | Nombre de jours (date de début et de fin incluses) et montant total (RG11) |
| `V_NOTE_ANNONCE`, `V_NOTE_PARTENAIRE`, `V_NOTE_CLIENT` | Notes moyennes et nombre d'avis publiés (RG20) |

**Modèles** (`app/Models/`, un par table) : `Client`, `Partenaire`, `Administrateur`, `Categorie`, `Annonce`, `Photo`, `OptionPremium`, `ActionModeration`, `PeriodeIndisponible`, `Reservation`, `Conversation`, `Message`, `Notification`, `EvaluationClient`, `EvaluationPartenaire`, `Facture`, `JournalEmail`, `Favori`.
Les statuts sont déclarés en constantes, avec exactement les valeurs des ENUM SQL : `Reservation::STATUT_EN_ATTENTE` = `'En attente'`, `Annonce::STATUT_ARCHIVEE` = `'Archivee'`, etc.

**Tâches de l'agent** (`app/Agent/`) : `MiseAJourStatuts`, `TransmissionInfosClient` (CU14), `FormulairesEvaluation` (CU15), `PublicationCommentaires` (CU16), `NotificationClients` (CU17), `ExpirationPremium` (BF-46), `RappelsLocation` (BF-47), `FacturesPdf` (BF-48).

**Services** (`app/Services/`) : `Mailer` (SMTP), `DeuxFacteurs` (2FA), `Carte` (points Leaflet / OpenStreetMap).

**Règles chiffrées** (durées premium, relances, notes) : `config/config.php`, clé `regles`.

## Arborescence

```
bivouak/
├── app/
│   ├── bootstrap.php     Démarrage commun (autoload, .env, base de données)
│   ├── Core/             Router, Controller, Model, Database, Auth, Csrf, Env, helpers
│   ├── Controllers/      Visiteur/, Auth/, Client/, Partenaire/, Admin/
│   ├── Models/           Une classe par table
│   ├── Agent/            Tâches automatiques de l'agent spécialisé
│   ├── Services/         Mailer, DeuxFacteurs, Carte
│   └── Views/            layouts/, partials/, emails/, errors/ + un dossier par espace
├── bin/agent.php         Point d'entrée de l'agent (CLI / cron)
├── config/               config.php (lit le .env), routes/ (un fichier de routes par membre)
├── database/             01_comptes … 05_favoris.sql (un fichier par membre, structure + données)
├── docker/php/           Dockerfile, vhost Apache, php.ini
├── docs/                 Cahier des charges, conception (MCD, UML), maquettes, benchmark, rapport
├── public/               Seul dossier exposé : index.php, .htaccess, assets/, uploads/
├── storage/              logs/, factures/ (non versionnés)
├── tests/                Unitaires/, Fonctionnels/
├── docker-compose.yml
└── .env.example
```

## Comment fonctionne une requête

**Page** : URL → `public/index.php` → `Router` (vérifie le rôle et le jeton CSRF) → `Espace\Controleur@methode` → modèle (PDO) → `render('espace/dossier/vue')`.

**AJAX** : `api('POST', 'api/client/reservations', {...})` dans `public/assets/js/ajax.js` → route `/api/...` → le contrôleur répond avec `$this->json(...)` → le JavaScript met à jour le DOM.

**Routes** : `public/index.php` assemble tous les fichiers de `config/routes/`.

**Protection par rôle** : le 4ᵉ élément d'une route (`'client'`, `'partenaire'`, `'admin'`) bloque l'accès aux autres comptes (RG12, section 9). Une page renvoie vers `/connexion`, une route `/api/` répond `403`.

Ajouter une fonctionnalité : la route existe déjà dans `config/routes/<votre-fichier>.php` → coder la méthode du contrôleur → les méthodes du modèle → la vue ou le JavaScript de la page (`public/assets/js/<page>.js`).

## Conventions de codage

| Élément | Convention | Exemple |
| --- | --- | --- |
| Langue | Français pour le métier (comme le cahier des charges) | `Reservation`, `calculerMontant()` |
| Classes PHP | PascalCase, un fichier par classe, namespace = dossier | `App\Controllers\Client\ReservationController` |
| Méthodes d'action | `index`, `afficher`, `creer`, `enregistrer`, `modifier`, `mettreAJour`, `archiver`, `supprimer` | `AnnonceController@archiver` |
| Variables | camelCase | `$dateDebut`, `$prixJour` |
| Constantes | MAJUSCULES | `STATUT_EN_ATTENTE` |
| Tables SQL | MAJUSCULES, singulier (MCD) | `RESERVATION`, `OPTION_PREMIUM` |
| Colonnes SQL | snake_case, clé `id_<table>` | `date_debut`, `id_annonce` |
| Vues SQL | `V_` + MAJUSCULES | `V_ANNONCE_VISIBLE` |
| URL | minuscules, tirets ; `/api/…` pour l'AJAX | `/partenaire/fiche-client`, `/api/annonces` |
| Vues et dossiers de vues | kebab-case | `partenaire/tableau-bord/index.php` |
| JavaScript | un fichier par page, camelCase | `recherche.js` → `chargerResultats()` |
| CSS | kebab-case, couleurs via les variables de `style.css` | `.carte-annonce`, `var(--orange)` |

Style PHP : **PSR-12**. Toujours citer le CU / BF / RG concerné en commentaire.

## Sécurité (section 9)

- Requêtes **préparées** PDO uniquement.
- `e($valeur)` pour tout affichage dans une vue.
- Formulaires : `<input type="hidden" name="_csrf" value="<?= e(App\Core\Csrf::token()) ?>">`. Les appels `api()` envoient le jeton automatiquement.
- `password_hash()` / `password_verify()` ; 2FA pour tous les comptes (BF-04, BF-50).
- Le fichier `.env` n'est **jamais** poussé.

## Travailler en équipe

- Qui possède quel fichier : [docs/REPARTITION.md](docs/REPARTITION.md)
- Branches, commits et pull requests : [CONTRIBUTING.md](CONTRIBUTING.md)

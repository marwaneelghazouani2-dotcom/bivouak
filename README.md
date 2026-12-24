# Bivouak — location de matériel de camping entre particuliers

Projet de Programmation Web Avancée (ENSA Tetouan). Application **Laravel 13** (modèle MVC) avec appels **AJAX**,
base **MariaDB**, et un agent automatique (tâches planifiées et emails).

Équipe : Marouane El Ghazouani (chef de projet), Lina Belcadi, Lamiae Aharram, Ilyass Cherradi, Taha El Mouadan.

## Lancer le projet

Prérequis : Docker Desktop et Git.

```bash
cp .env.example .env
docker compose up -d --build
```

Sous Windows, le plus simple : `powershell -ExecutionPolicy Bypass -File .\demarrer.ps1`
(il choisit un autre port si 8080, 8081, 8025 ou 3307 est déjà pris, puis affiche les adresses).

| Service | Adresse |
|---|---|
| Site | http://localhost:8080 |
| phpMyAdmin | http://localhost:8081 (bivouak / bivouak) |
| Emails de test (Mailpit) | http://localhost:8025 |

Au premier démarrage, le conteneur installe les dépendances (`composer install`) et crée la clé
de l'application. La base est créée à partir de `database/sql/` (fichiers exécutés dans l'ordre).
Pour une base déjà créée, exécuter le nouveau script SQL numéroté une seule fois après les tables
qu'il référence (par exemple `database/sql/09_lamiae_signalements_avis.sql` pour les signalements d'annonces et d'avis).

## Où est le MVC dans Laravel ?

| Rôle | Dossier |
|---|---|
| **Modèle** (une classe par table) | `app/Models/` |
| **Vue** (pages Blade) | `resources/views/` |
| **Contrôleur** (un par écran ou groupe d'actions) | `app/Http/Controllers/{Visiteur,Auth,Client,Partenaire,Admin}/` |
| Routes (un fichier par membre) | `routes/<prenom>.php` |
| Agent (tâches planifiées) | `app/Console/Commands/` + `routes/console.php` |
| Emails | `app/Mail/` + `resources/views/emails/` |
| CSS, JavaScript, images | `public/css/`, `public/js/`, `public/img/` |
| Structure de la base | `database/sql/` |
| Tests | `tests/Feature/<Prenom>/` |

Un appel AJAX : `public/js/ajax.js` fournit `api(méthode, url, données)` qui envoie le jeton CSRF ;
le contrôleur répond avec `response()->json(...)`. Exemple complet : bouton « Tester l'AJAX » sur l'accueil
(route `/api/ping` dans `routes/marouane.php`, script `public/js/app.js`).

## Documents

- `docs/REPARTITION.md` — qui fait quoi, fichier par fichier
- `docs/METHODE_DE_TRAVAIL.md` — planning, méthode, grille de sécurité
- `docs/contrats/` — routes et formats fournis par chacun
- `docs/tests-fonctionnels/` — checklists des tests croisés
- `CONTRIBUTING.md` — branches et pull requests
- `docs/cahier-des-charges.pdf`

## Sans Docker (XAMPP)

PHP 8.3 et Composer requis. Créer la base `bivouak` dans phpMyAdmin, importer les fichiers
`database/sql/` dans l'ordre, puis dans `.env` : `DB_HOST=127.0.0.1`, `DB_USERNAME=root`, `DB_PASSWORD=`.

```bash
composer install
php artisan key:generate
php artisan serve        # http://localhost:8000
php artisan schedule:work   # l'agent, dans un second terminal
```

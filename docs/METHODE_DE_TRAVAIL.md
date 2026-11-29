# Méthode de travail — comment avancer en parallèle et maîtriser le projet

## 1. Le principe : la tranche complète

Personne n'est « le frontend » ou « le backend ». Chaque fonctionnalité est faite d'un bout à l'autre
par la même personne, dans cet ordre :

1. **Base** : la table existe dans `database/sql/` ; ajouter des données de démonstration à la fin de son fichier.
2. **Modèle** : compléter `$fillable` et les relations dans `app/Models/`.
3. **Route** : déjà écrite dans `routes/<prenom>.php`.
4. **Contrôleur** : lire la requête, valider (`$request->validate`), appeler le modèle.
5. **Vue Blade** : afficher avec `{{ }}`, `@csrf` dans chaque formulaire.
6. **AJAX** : `api('POST', 'api/...', donnees)` dans le fichier JS de la page.
7. **Test** : un test automatique dans `tests/Feature/<Prenom>/` + la checklist `docs/tests-fonctionnels/`.
8. **Sécurité** : passer la grille de la section 5.

Une fonctionnalité est **finie** quand les 8 étapes sont faites, que `php artisan test` passe
et que le testeur croisé a coché sa checklist.

## 2. Démarrer (une seule fois)

```bash
git clone https://github.com/<organisation>/bivouak.git
cd bivouak
cp .env.example .env
docker compose up -d --build      # 1er lancement : composer install automatique (quelques minutes)
docker compose logs -f app        # attendre « apache2 -D FOREGROUND »
git switch develop
git switch -c feature/<prenom>
```

- Site : http://localhost:8080 — phpMyAdmin : http://localhost:8081 — emails : http://localhost:8025
- Comptes de démonstration (mot de passe `motdepasse`) : `mehdi@bivouak.test` (client),
  `youssef@bivouak.test` (partenaire), `admin@bivouak.test` (admin).
- Sans attendre la vraie connexion d'Ilyass : http://localhost:8080/dev/connexion/partenaire/1
  (ou `client/1`, `admin/1`). Cette route n'existe qu'en local.
- Base modifiée et à recharger : `docker compose down -v && docker compose up -d`.

Commandes utiles (dans le conteneur : `docker compose exec app bash`) :

| Commande | À quoi elle sert |
|---|---|
| `php artisan route:list` | voir toutes les routes, leur nom et leur middleware |
| `php artisan test --filter=<Prenom>` | lancer ses tests |
| `php artisan tinker` | essayer une requête Eloquent : `App\Models\Annonce::where('ville','Marrakech')->get()` |
| `php artisan agent:statuts` | lancer une tâche de l'agent à la main |
| `php artisan view:clear` | vider le cache des vues Blade |

## 3. Le planning jusqu'à l'alpha (4 décembre)

| Jour | Tout le monde | Marouane (chef) |
|---|---|---|
| **Dim 29 nov** | cloner, lancer Docker, créer sa branche | pousser le socle sur `develop`, créer les branches et le Trello |
| **Lun 30 nov** | **journée de prise en main** (section 4) puis 1re tranche complète | aider chacun à lancer le projet |
| **Mar 1 déc** | 2e tranche ; ouvrir sa 1re PR vers `develop` | 20h : point d'étape |
| **Mer 2 déc** | finir les pages de l'alpha ; tests croisés | 20h : **1re fusion** (Ilyass → Taha → Lina → Lamiae → Marouane) |
| **Jeu 3 déc** | corriger ce que les tests croisés ont trouvé | 20h : **2e fusion**, test complet sur `develop` |
| **Ven 4 déc** | — | `develop` → `main`, tag `v0.1-alpha`, remise |

**Contenu de l'alpha** : chaque membre livre au moins **une tranche complète** qui fonctionne
(Lina : recherche ; Ilyass : inscription + connexion ; Taha : déposer une annonce ;
Lamiae : catégories admin ; Marouane : messagerie), les autres pages restent en « à réaliser ».
Bêta (11 déc) : toutes les fonctionnalités. VF (16 déc) : agent, finitions, rapport, hébergement.

## 4. Comment maîtriser (et pas seulement livrer)

1. **Journée de prise en main (30 nov).** Chacun lit dans la documentation Laravel
   (laravel.com/docs) : *Routing*, *Controllers*, *Blade Templates*, *Eloquent: Getting Started*,
   *Validation*, *Authentication*, *CSRF Protection*. Puis chacun refait seul l'exemple `/api/ping`
   (route → contrôleur → JSON → bouton AJAX) dans sa propre page.
2. **Règle « je l'explique »** : on ne pousse aucune ligne qu'on ne sait pas expliquer.
   Au point du soir, chacun explique en 2 minutes une notion qu'il a utilisée (middleware, relation
   Eloquent, `@push`, validation…). Le 18 décembre, le jury peut interroger n'importe qui sur n'importe quelle partie.
3. **Binômes tournants.** Le testeur croisé est aussi le binôme : 30 minutes de programmation à deux
   par semaine sur le code de l'autre (l'un écrit, l'autre guide). Ainsi chacun lit trois autres
   parties du projet avant la soutenance.
4. **Relecture des PR.** Le testeur croisé relit et approuve la PR. Il pose au moins une question
   (« pourquoi ce choix ? »). Le référent sécurité concerné vérifie son point.
5. **Fiche personnelle** : chacun tient dans `docs/notes/<prenom>.md` (optionnel) ce qu'il a appris
   et les erreurs rencontrées : c'est la matière du rapport.
6. **IA** : selon le sujet, uniquement pour déboguer une erreur, pas pour écrire les fonctionnalités.

## 5. Grille de sécurité (à passer avant chaque PR)

| Point | Vérification | Référent |
|---|---|---|
| Injections SQL | Eloquent ou `DB::select('... ?', [$x])` ; jamais une saisie collée dans du SQL | Marouane |
| XSS | `{{ $x }}` dans Blade ; jamais `{!! !!}` ni `innerHTML` avec une saisie (utiliser `textContent`) | Lina |
| CSRF et rôles | `@csrf` dans chaque formulaire ; bon middleware `auth:...` ; on vérifie que la ressource appartient à l'utilisateur | Lamiae |
| Authentification | `Hash::make` / `Auth::attempt` ; session régénérée ; compte bloqué refusé ; tentatives limitées | Ilyass |
| Fichiers envoyés | `'photo' => 'image|mimes:jpg,png,webp|max:2048'` ; nom aléatoire (`store()`) | Taha |
| Secrets | `.env` jamais poussé ; aucun mot de passe dans le code | Marouane |

## 6. Rituels

- **Slack, chaque matin** dans `#daily` : hier / aujourd'hui / blocage.
- **Trello** : À faire → En cours → En test → Fini. Une carte = une tranche complète.
- **Bloqué plus de 30 minutes** : on écrit sur `#entraide` avec le message d'erreur et ce qu'on a essayé.
- **Point du soir à 20h** (15 min) : avancement, démonstration rapide, une notion expliquée.

# Scénario de test complet — version bêta

Rédigé par **Ilyass**. À dérouler en entier avant la fusion de `develop` dans `main` (bêta du 11 décembre).
Chaque membre peut l'exécuter : cocher, et noter tout problème dans la PR concernée (nom du propriétaire du fichier).

**Préparation**
- `docker compose up -d`, site : http://localhost:8082, emails : http://localhost:8025 (Mailpit), base : http://localhost:8083
- `docker compose exec -u www-data app php artisan test` : tout doit passer avant de commencer
- Comptes de démonstration (mot de passe `motdepasse`) : client `mehdi@bivouak.test`, client `sara@bivouak.test`, partenaire `youssef@bivouak.test`, admin `admin@bivouak.test`
- Utiliser des dates **en 2027** pour les réservations de test (les tests automatiques utilisent les dates d'aujourd'hui)

## 1. Visiteur (non connecté) — Lina, Ilyass

| Fait | Étape | Résultat attendu |
|---|---|---|
| [ ] | Ouvrir l'accueil `/` | La page s'affiche, menu Explorer / Connexion / Inscription |
| [ ] | `/recherche` : filtrer par ville, catégorie, prix | Les annonces changent sans recharger la page (AJAX) ; pas d'adresse exacte affichée |
| [ ] | Prix négatif ou date de début seule dans les filtres | Message d'erreur, aucune annonce fausse |
| [ ] | Ouvrir la fiche d'une annonce | Titre, prix en MAD, disponibilités ; bouton « Contacter » qui demande de se connecter |
| [ ] | Aller directement sur `/client/reservations`, `/partenaire`, `/admin` | Renvoyé vers `/connexion` |

## 2. Inscription et connexion — Ilyass

| Fait | Étape | Résultat attendu |
|---|---|---|
| [ ] | `/inscription` : créer un client avec un email neuf | Compte créé |
| [ ] | `/inscription/partenaire` avec le même email (RG2) | Accepté : un client et un partenaire peuvent partager un email |
| [ ] | `/connexion` avec `mehdi@bivouak.test` | Redirection vers la page du code ; email « Votre code de connexion » dans Mailpit |
| [ ] | Saisir un mauvais code, puis le bon | Mauvais code refusé ; bon code = connecté |
| [ ] | Réutiliser le même code après déconnexion | Refusé |
| [ ] | 5 mots de passe faux de suite, puis le bon | « Trop de tentatives. Réessayez dans 15 minute(s). » (débloquer : `php artisan cache:clear`) |

## 3. Client — Ilyass, Marouane, Lina

| Fait | Étape | Résultat attendu |
|---|---|---|
| [ ] | `/client` (Mon espace) | Bonjour + prochaine sortie + compteurs (réservations, messages, notifications, favoris) |
| [ ] | `/client/reservations` : choisir une annonce et des dates en 2027 | Le montant s'affiche : jours × prix + livraison = total en MAD (RG11) |
| [ ] | Cocher « Avec livraison » sur une annonce qui la propose | Les frais de livraison s'ajoutent au total |
| [ ] | Cliquer sur « Réserver » plusieurs fois très vite | Une seule réservation, statut « En attente » |
| [ ] | Réserver les mêmes dates avec `sara@bivouak.test` | Refusé : « Chevauchement avec une autre réservation » (RG9) |
| [ ] | Dates hors de la période de l'annonce | Refusé |
| [ ] | Annuler une réservation « En attente » | Statut « Annulée », le bouton disparaît |
| [ ] | Ajouter / retirer une annonce des favoris, ouvrir `/client/favoris` | La liste suit les changements |
| [ ] | Contacter le partenaire depuis une annonce, envoyer un message | Le message apparaît dans `/client/messages` |
| [ ] | Envoyer un téléphone ou un email dans un message (RG15) | Refusé avec un message clair ; après 3 essais : envoi suspendu 24 h |
| [ ] | `/client/notifications` : couper puis réactiver (RG23) | Le choix est enregistré |

## 4. Partenaire — Taha, Marouane

| Fait | Étape | Résultat attendu |
|---|---|---|
| [ ] | Se connecter avec `youssef@bivouak.test` (code dans Mailpit) | Tableau de bord du partenaire |
| [ ] | Déposer une annonce, puis la modifier | Elle apparaît dans « Mes annonces » et dans la recherche publique |
| [ ] | Archiver puis réactiver l'annonce | Archivée : invisible dans la recherche ; réactivée : visible |
| [ ] | `/partenaire/demandes` : accepter la demande du client | Statut « Confirmée » côté client |
| [ ] | Refuser une autre demande | Statut « Refusée » côté client |
| [ ] | Ouvrir la fiche du client d'une réservation | Infos du client (RG22), sans données d'un autre client |
| [ ] | `/partenaire/messages` : répondre au client | Le client voit la réponse sans recharger la page |
| [ ] | Changer ses disponibilités | Une réservation sur une période fermée est refusée |

## 5. Administrateur — Lamiae

| Fait | Étape | Résultat attendu |
|---|---|---|
| [ ] | Se connecter avec `admin@bivouak.test` (code dans Mailpit) | Tableau de bord de l'administrateur |
| [ ] | Ajouter une catégorie, puis la même une deuxième fois | Ajoutée ; le doublon est refusé |
| [ ] | Bloquer le client `sara@bivouak.test` | Sara ne peut plus se connecter (« Ce compte est bloqué ») ni écrire de message |
| [ ] | Réactiver Sara | Elle peut de nouveau se connecter |
| [ ] | Modération : supprimer une annonce | Elle disparaît de la recherche |
| [ ] | Ouvrir `/client/factures` avec un client ayant une réservation terminée | La facture PDF peut être téléchargée uniquement par le client concerné |

## 6. Agents et cycle de vie d'une réservation — Ilyass

| Fait | Étape | Résultat attendu |
|---|---|---|
| [ ] | `php artisan agent:statuts` avec une réservation Confirmée qui commence aujourd'hui | Elle passe « En cours » |
| [ ] | `php artisan agent:rappels` avec une location qui commence demain | Email de rappel dans Mailpit |
| [ ] | Réservation « En attente » dont la date est arrivée | Elle n'est jamais démarrée |

## 7. Sécurité, sur tout le site

| Fait | Étape | Résultat attendu |
|---|---|---|
| [ ] | Client connecté : ouvrir `/api/client/conversations/{id}/messages` d'une conversation d'un autre | 404 |
| [ ] | Client connecté : annuler la réservation d'un autre client (via l'API) | 403 |
| [ ] | Client connecté : ouvrir `/partenaire` ou `/admin` | Refusé |
| [ ] | Écrire `<script>alert(1)</script>` dans un message ou une annonce | Affiché comme du texte, aucune alerte |
| [ ] | Plus de 10 envois de message en une minute | Refusé (429) avec un message clair |

Bilan : nombre de lignes cochées / total, et liste des problèmes trouvés avec le nom du propriétaire.

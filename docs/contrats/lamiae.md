# Contrat de Lamiae

Ce que Lamiae fournit aux autres. **On ne change pas un nom de route, une URL ou un format JSON
sans prévenir l'équipe sur Slack** : les autres codent leurs liens et leurs appels AJAX avec.

## Routes

| Verbe | URL | Nom (`route('…')`) | Accès |
|---|---|---|---|
| `GET` | `/admin` | `admin.tableau-bord` | auth:admin |
| `GET` | `/admin/categories` | `admin.categories` | auth:admin |
| `POST` | `/api/admin/categories` | `api.admin.categories.enregistrer` | auth:admin |
| `POST` | `/api/admin/categories/{id}` | `api.admin.categories.mettre-a-jour` | auth:admin |
| `POST` | `/api/admin/categories/{id}/supprimer` | `api.admin.categories.supprimer` | auth:admin |
| `GET` | `/admin/utilisateurs` | `admin.utilisateurs` | auth:admin |
| `POST` | `/api/admin/utilisateurs/{type}/{id}/bloquer` | `api.admin.utilisateurs.bloquer` | auth:admin |
| `POST` | `/api/admin/utilisateurs/{type}/{id}/reactiver` | `api.admin.utilisateurs.reactiver` | auth:admin |
| `GET` | `/admin/moderation` | `admin.moderation` | auth:admin |
| `POST` | `/api/admin/annonces/{id}/supprimer` | `api.admin.annonces.supprimer` | auth:admin |
| `POST` | `/api/admin/avis/{type}/{id}/masquer` | `api.admin.avis.masquer` | auth:admin |
| `GET` | `/admin/reclamations` | `admin.reclamations` | auth:admin |
| `POST` | `/api/admin/reclamations/{id}/statut` | `api.admin.reclamations.statut` | auth:admin |
| `GET` | `/client/evaluations/{reservationId}` | `client.evaluations` | auth:client |
| `POST` | `/api/client/evaluations` | `api.client.evaluations` | auth:client |
| `GET` | `/client/evaluations` | `client.evaluations.index` | auth:client |
| `POST` | `/api/partenaire/evaluations` | `api.partenaire.evaluations` | auth:partenaire |
| `GET` | `/partenaire/evaluations` | `partenaire.evaluations.index` | auth:partenaire |
| `GET` | `/client/factures` | `client.factures` | auth:client |
| `GET` | `/client/factures/{id}/telecharger` | `client.factures.telecharger` | auth:client, propriétaire de la réservation |

Les factures PDF sont enregistrées sur le disque privé `storage/app/private/factures/`. Le téléchargement passe par la route authentifiée et vérifie que la réservation appartient au client connecté.

## Format des réponses AJAX (toutes les routes `/api/...`)

- Succès : code 200 ou 201, `{"ok": true, ...données}`
- Erreur de validation : code 422, `{"message": "...", "errors": {"champ": ["..."]}}` (automatique avec `$request->validate()`)
- Refus d'accès : code 403 ; non connecté : code 401
- Pas encore fait : code 501, `{"erreur": "Non implémenté ..."}`

## Variables passées aux vues

Toujours `$titre`. Ajouter ici les autres variables au fur et à mesure (ex. `$annonces`, `$reservation`).

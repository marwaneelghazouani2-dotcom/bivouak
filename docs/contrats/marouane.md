# Contrat de Marouane

Ce que Marouane fournit aux autres. **On ne change pas un nom de route, une URL ou un format JSON
sans prévenir l'équipe sur Slack** : les autres codent leurs liens et leurs appels AJAX avec.

## Routes

| Verbe | URL | Nom (`route('…')`) | Accès |
|---|---|---|---|
| `GET` | `/client/messages` | `client.messages` | auth:client |
| `GET` | `/api/client/conversations/{id}/messages` | `api.client.messages` | auth:client |
| `POST` | `/api/client/conversations/{id}/messages` | `api.client.messages.envoyer` | auth:client |
| `GET` | `/partenaire/messages` | `partenaire.messages` | auth:partenaire |
| `GET` | `/api/partenaire/conversations/{id}/messages` | `api.partenaire.messages` | auth:partenaire |
| `POST` | `/api/partenaire/conversations/{id}/messages` | `api.partenaire.messages.envoyer` | auth:partenaire |
| `GET` | `/client/notifications` | `client.notifications` | auth:client |
| `POST` | `/api/client/notifications` | `api.client.notifications` | auth:client |

## Format des réponses AJAX (toutes les routes `/api/...`)

- Succès : code 200 ou 201, `{"ok": true, ...données}`
- Erreur de validation : code 422, `{"message": "...", "errors": {"champ": ["..."]}}` (automatique avec `$request->validate()`)
- Refus d'accès : code 403 ; non connecté : code 401
- Pas encore fait : code 501, `{"erreur": "Non implémenté ..."}`

## Variables passées aux vues

Toujours `$titre`. Ajouter ici les autres variables au fur et à mesure (ex. `$annonces`, `$reservation`).

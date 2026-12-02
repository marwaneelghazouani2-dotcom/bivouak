# Contrat de Marouane

Ce que Marouane fournit aux autres. **On ne change pas un nom de route, une URL ou un format JSON
sans prévenir l'équipe sur Slack** : les autres codent leurs liens et leurs appels AJAX avec.

## Routes

| Verbe | URL | Nom (`route('…')`) | Accès |
|---|---|---|---|
| `GET` | `/client/messages` | `client.messages` | auth:client |
| `POST` | `/api/client/conversations` | `api.client.conversations.demarrer` | auth:client |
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

## Messagerie : formats JSON

- `POST /api/client/conversations` avec `{"id_annonce": 3}` → `{"ok": true, "id_conversation": 5, "url": "…/client/messages?conversation=5"}`
  (201 si nouvelle, 200 si elle existait). **Pour Lina** : le bouton « Contacter le partenaire » de la fiche annonce
  appelle cette route puis redirige vers `url`.
- `GET /api/{client|partenaire}/conversations/{id}/messages` → `{"ok": true, "moi": "CLIENT", "messages": [{"num_message": 1, "contenu": "…", "date_envoi": "2026-12-01 10:00:00", "expediteur_type": "CLIENT"}]}`
- `POST /api/{client|partenaire}/conversations/{id}/messages` avec `{"contenu": "…"}` → 201 `{"ok": true, "num_message": 3}` ;
  422 si vide, trop long (> 1000) ou contenant un email ou un téléphone (RG15) ; 404 si la conversation n'est pas à lui.

## Variables passées aux vues

Toujours `$titre`. Ajouter ici les autres variables au fur et à mesure (ex. `$annonces`, `$reservation`).

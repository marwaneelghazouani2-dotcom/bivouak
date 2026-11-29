# Contrat de Lina

Ce que Lina fournit aux autres. **On ne change pas un nom de route, une URL ou un format JSON
sans prévenir l'équipe sur Slack** : les autres codent leurs liens et leurs appels AJAX avec.

## Routes

| Verbe | URL | Nom (`route('…')`) | Accès |
|---|---|---|---|
| `GET` | `/` | `accueil` | — |
| `GET` | `/recherche` | `recherche` | — |
| `GET` | `/api/annonces` | `api.annonces.index` | — |
| `GET` | `/annonces/{id}` | `annonces.afficher` | — |
| `GET` | `/api/annonces/{id}/disponibilites` | `api.annonces.disponibilites` | — |
| `GET` | `/client/favoris` | `client.favoris` | auth:client |
| `POST` | `/api/client/favoris/{id}` | `api.client.favoris.basculer` | auth:client |
| `GET` | `/partenaire` | `partenaire.tableau-bord` | auth:partenaire |
| `GET` | `/partenaire/profil` | `partenaire.profil` | auth:partenaire |

## Format des réponses AJAX (toutes les routes `/api/...`)

- Succès : code 200 ou 201, `{"ok": true, ...données}`
- Erreur de validation : code 422, `{"message": "...", "errors": {"champ": ["..."]}}` (automatique avec `$request->validate()`)
- Refus d'accès : code 403 ; non connecté : code 401
- Pas encore fait : code 501, `{"erreur": "Non implémenté ..."}`

## Variables passées aux vues

Toujours `$titre`. Ajouter ici les autres variables au fur et à mesure (ex. `$annonces`, `$reservation`).

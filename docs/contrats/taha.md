# Contrat de Taha

Ce que Taha fournit aux autres. **On ne change pas un nom de route, une URL ou un format JSON
sans prévenir l'équipe sur Slack** : les autres codent leurs liens et leurs appels AJAX avec.

## Routes

| Verbe | URL | Nom (`route('…')`) | Accès |
|---|---|---|---|
| `GET` | `/partenaire/annonces` | `partenaire.annonces` | auth:partenaire |
| `GET` | `/partenaire/annonces/creer` | `partenaire.annonces.creer` | auth:partenaire |
| `POST` | `/partenaire/annonces` | `partenaire.annonces.enregistrer` | auth:partenaire |
| `GET` | `/partenaire/annonces/{id}/modifier` | `partenaire.annonces.modifier` | auth:partenaire |
| `POST` | `/partenaire/annonces/{id}` | `partenaire.annonces.mettre-a-jour` | auth:partenaire |
| `POST` | `/api/partenaire/annonces/{id}/archiver` | `api.partenaire.annonces.archiver` | auth:partenaire |
| `POST` | `/api/partenaire/annonces/{id}/reactiver` | `api.partenaire.annonces.reactiver` | auth:partenaire |
| `POST` | `/api/partenaire/annonces/{id}/premium` | `api.partenaire.premium` | auth:partenaire |
| `GET` | `/partenaire/demandes` | `partenaire.demandes` | auth:partenaire |
| `POST` | `/api/partenaire/demandes/{id}/accepter` | `api.partenaire.demandes.accepter` | auth:partenaire |
| `POST` | `/api/partenaire/demandes/{id}/refuser` | `api.partenaire.demandes.refuser` | auth:partenaire |
| `GET` | `/partenaire/clients/{id}` | `partenaire.fiche-client` | auth:partenaire |
| `GET` | `/partenaire/disponibilites` | `partenaire.disponibilites` | auth:partenaire |
| `POST` | `/api/partenaire/disponibilites` | `api.partenaire.disponibilites` | auth:partenaire |

## Format des réponses AJAX (toutes les routes `/api/...`)

- Succès : code 200 ou 201, `{"ok": true, ...données}`
- Erreur de validation : code 422, `{"message": "...", "errors": {"champ": ["..."]}}` (automatique avec `$request->validate()`)
- Refus d'accès : code 403 ; non connecté : code 401
- Pas encore fait : code 501, `{"erreur": "Non implémenté ..."}`

## Variables passées aux vues

Toujours `$titre`. Ajouter ici les autres variables au fur et à mesure (ex. `$annonces`, `$reservation`).

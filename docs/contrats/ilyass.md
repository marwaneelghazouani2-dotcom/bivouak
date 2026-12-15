# Contrat de Ilyass

Ce que Ilyass fournit aux autres. **On ne change pas un nom de route, une URL ou un format JSON
sans prévenir l'équipe sur Slack** : les autres codent leurs liens et leurs appels AJAX avec.

## Routes

| Verbe | URL | Nom (`route('…')`) | Accès |
|---|---|---|---|
| `GET` | `/inscription` | `inscription` | guest:client,partenaire,admin |
| `POST` | `/inscription` | `inscription.enregistrer` | guest:client,partenaire,admin |
| `GET` | `/connexion` | `connexion` | guest:client,partenaire,admin |
| `POST` | `/connexion` | `connexion.verifier` | guest:client,partenaire,admin |
| `GET` | `/connexion/verification` | `connexion.code` | — |
| `POST` | `/connexion/verification` | `connexion.code.verifier` | — |
| `POST` | `/connexion/verification/renvoyer` | `connexion.code.renvoyer` | — (3 envois par IP en 10 min) |
| `POST` | `/deconnexion` | `deconnexion` | — |
| `GET` | `/assistant` | `assistant` | — (public) |
| `POST` | `/api/assistant` | `api.assistant` | — (public, 30 messages par minute) |
| `GET` | `/client/reservations` | `client.reservations` | auth:client |
| `POST` | `/api/client/reservations/montant` | `api.client.reservations.montant` | auth:client |
| `POST` | `/api/client/reservations` | `api.client.reservations.enregistrer` | auth:client |
| `POST` | `/api/client/reservations/{id}/annuler` | `api.client.reservations.annuler` | auth:client |

## Format des réponses AJAX (toutes les routes `/api/...`)

- Succès : code 200 ou 201, `{"ok": true, ...données}`
- Erreur de validation : code 422, `{"message": "...", "errors": {"champ": ["..."]}}` (automatique avec `$request->validate()`)
- Refus d'accès : code 403 ; non connecté : code 401
- Pas encore fait : code 501, `{"erreur": "Non implémenté ..."}`

## Variables passées aux vues

Toujours `$titre`. Ajouter ici les autres variables au fur et à mesure (ex. `$annonces`, `$reservation`).

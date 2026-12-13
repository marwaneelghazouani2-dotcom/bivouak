# Contrat de Taha

Ce que Taha fournit aux autres.

**Important :** on ne change pas un nom de route, une URL ou un format JSON sans prévenir l'équipe sur Slack. Les autres membres utilisent ces éléments dans leurs liens et leurs appels AJAX.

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

## Format des réponses AJAX

Toutes les routes `/api/...` doivent respecter les conventions suivantes.

### Succès

- Code HTTP : `200` ou `201`.
- La réponse JSON contient obligatoirement `ok: true`.
- Les autres champs existants sont conservés.

Exemple :

```json
{
    "ok": true,
    "message": "Opération effectuée avec succès."
}
```

### Erreur de validation

- Code HTTP : `422`.
- Format Laravel :

```json
{
    "message": "The given data was invalid.",
    "errors": {
        "champ": [
            "Message d'erreur."
        ]
    }
}
```

La validation utilise notamment `$request->validate()`.

### Autres erreurs

- Refus d'accès : code `403`.
- Utilisateur non authentifié : comportement selon le middleware et le contexte de la requête.
- Erreur métier : message explicite adapté à l'opération.

## Variables passées aux vues

### Annonces

| Vue | Variables |
|---|---|
| `partenaire.annonces.index` | `$titre`, `$annonces` |
| `partenaire.annonces.formulaire` (création) | `$titre`, `$categories` |
| `partenaire.annonces.formulaire` (modification) | `$titre`, `$annonce`, `$categories` |

### Disponibilités

| Vue | Variables |
|---|---|
| `partenaire.disponibilites` | `$titre`, `$annonces` |

Chaque annonce permet d'accéder à ses périodes indisponibles.

### Fiche client

Vue : `partenaire.fiche-client`.

Variables transmises :

- `$titre`
- `$client`
- `$reservations`
- `$coordonneesVisibles`
- `$noteClient`

Les coordonnées du client ne sont affichées que lorsque la règle de visibilité est satisfaite.

### Demandes

Les variables de cette vue doivent rester cohérentes avec celles transmises par `DemandeController`.

## Règles de sécurité appliquées par Taha

- Toutes les routes du partenaire utilisent le middleware `auth:partenaire`.
- Chaque annonce modifiée, archivée ou réactivée est vérifiée par rapport à l'identifiant du partenaire connecté.
- Les données affichées dans Blade utilisent l'échappement `{{ }}`.
- Les formulaires utilisent la protection CSRF.
- Les requêtes AJAX transmettent le jeton CSRF avec l'en-tête `X-CSRF-TOKEN`.
- Les scripts JavaScript utilisent `textContent` pour afficher les données dynamiques et évitent `innerHTML` avec des données utilisateur.
- Les photos sont validées avec les formats JPG, PNG et WEBP et une taille maximale de 2 Mo.
- Les photos sont enregistrées avec `store()` sur le disque `public`.
- Les requêtes SQL utilisent Eloquent ou Query Builder avec des paramètres.

## État des vérifications

| Élément | État |
|---|---|
| Routes du partenaire | Vérifiées |
| Contrôle de propriété des annonces | Vérifié |
| Protection CSRF des formulaires et AJAX | Vérifiée |
| Échappement Blade | Vérifié |
| Affichage dynamique JavaScript sécurisé | Vérifié |
| Validation des formats de photos | Correction apportée, à vérifier globalement |
| Protection des coordonnées client | Vérifiée dans le contrôleur et la vue |
| Harmonisation des réponses JSON | 7 réponses de succès vérifiées dans les contrôleurs |
| Tests automatisés | À effectuer lors de la phase finale |
| Tests manuels | À effectuer lors de la phase finale |

## Règles de collaboration

- Ne pas modifier les routes, URL ou formats JSON sans prévenir l'équipe.
- Respecter les responsabilités de chaque membre.
- Signaler les changements de contrat aux autres membres sur Slack.
- Ne pas déclarer une tâche terminée avant sa vérification.
- Effectuer les tests automatisés et manuels lors de la phase globale de vérification finale.

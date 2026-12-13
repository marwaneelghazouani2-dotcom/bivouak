# Tests fonctionnels — partie de Taha

Rédigé par **Taha**, exécuté par **Marouane** avant chaque fusion (testeur croisé).
Cocher, et noter le problème dans la PR si un test échoue.

| Fait | Scénario | Résultat |
|---|---|---|
| [x] | CU8 Déposer une annonce avec photos (formulaire, validation, photo à nom aléatoire, liste Mes annonces) | OK testé le 02/12 : annonce et photo en base, fichier à nom aléatoire |
| [x] | CU9 Modifier, archiver, réactiver une annonce | Testé manuellement |
| [x] | CU10 Activer une option premium ; une seconde période qui chevauche est refusée (RG8) | Testé manuellement |
| [x] | CU13 Accepter ou refuser une demande ; BF-30 bloquer des dates | Testé manuellement |
| [x] | CU11 La fiche client montre ses notes, pas ses coordonnées avant confirmation | Testé manuellement |
| [x] | Validation : prix négatif, dates inversées, livraison sans zone → refusés, aucune annonce créée | OK testé le 02/12 |
| [x] | Visiteur non connecté redirigé vers /connexion (liste, formulaire, dépôt) | OK : `php artisan test --filter=Taha`, 3 passed |
| [x] | Sécurité : envoyer un .php renommé en .jpg → refusé | OK testé le 02/12 |
| [x] | Sécurité : ouvrir /partenaire/annonces/<id d'un autre>/modifier → 403 | OK testé manuellement |

Tests automatiques : `php artisan test --filter=Taha`
# Tests fonctionnels — partie de Taha

Rédigé par **Taha**, exécuté par **Marouane** avant chaque fusion (testeur croisé).
Cocher, et noter le problème dans la PR si un test échoue.

| Fait | Scénario | Résultat |
|---|---|---|
| [ ] | CU8 Déposer une annonce avec photos ; CU9 la modifier, l'archiver, la réactiver | |
| [ ] | CU10 Activer une option premium ; une seconde période qui chevauche est refusée (RG8) | |
| [ ] | CU13 Accepter ou refuser une demande ; BF-30 bloquer des dates | |
| [ ] | CU11 La fiche client montre ses notes, pas ses coordonnées avant confirmation | |
| [ ] | Sécurité : envoyer un .php renommé en .jpg → refusé ; ouvrir /partenaire/annonces/<id d'un autre>/modifier → 403 | |

Tests automatiques : `php artisan test --filter=Taha`

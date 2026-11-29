# Tests fonctionnels — partie de Ilyass

Rédigé par **Ilyass**, exécuté par **Taha** avant chaque fusion (testeur croisé).
Cocher, et noter le problème dans la PR si un test échoue.

| Fait | Scénario | Résultat |
|---|---|---|
| [ ] | CU2 Créer un compte client et un compte partenaire avec le même email (RG2) | |
| [ ] | CU3 Connexion avec le code reçu par email ; un code expiré ou réutilisé est refusé | |
| [ ] | CU4 Réserver des dates libres → En attente ; des dates déjà prises → refusé (RG9) ; le montant est juste (RG11) | |
| [ ] | L'agent fait passer une réservation Confirmée → En cours → Terminée | |
| [ ] | Sécurité : 5 mauvais mots de passe → blocage temporaire ; compte bloqué refusé | |

Tests automatiques : `php artisan test --filter=Ilyass`

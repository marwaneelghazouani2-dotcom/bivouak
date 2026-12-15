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
| [ ] | CU3 « Renvoyer le code » : un nouveau code arrive, l'ancien est refusé ; l'email affiché est masqué (m•••@…) | |
| [ ] | RG3 Un client connecté que l'admin bloque est déconnecté au clic suivant | |
| [ ] | RG3 L'annonce d'un partenaire bloqué ne peut pas être réservée | |
| [ ] | 8.1 Une réservation confirmée s'annule avant le premier jour, plus après | |
| [ ] | Assistant : « camping à Marrakech du 20 au 23 décembre pour 4 personnes, 100 MAD » → résumé + annonces ; « comment annuler ? » → réponse puis reprise | |

Tests automatiques : `php artisan test --filter=Ilyass`

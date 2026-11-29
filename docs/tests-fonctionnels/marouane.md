# Tests fonctionnels — partie de Marouane

Rédigé par **Marouane**, exécuté par **Lina** avant chaque fusion (testeur croisé).
Cocher, et noter le problème dans la PR si un test échoue.

| Fait | Scénario | Résultat |
|---|---|---|
| [ ] | CU5 Un client et un partenaire échangent des messages ; un message contenant un email ou un téléphone est refusé (RG15) | |
| [ ] | CU14 Après confirmation, l'agent envoie au partenaire les coordonnées du client (visible dans Mailpit) (RG16) | |
| [ ] | CU7 / CU17 Un client reçoit une notification quand une annonce correspond à ses favoris | |
| [ ] | Sécurité : essayer une injection SQL (' OR 1=1 --) dans la messagerie et la recherche | |

Tests automatiques : `php artisan test --filter=Marouane`

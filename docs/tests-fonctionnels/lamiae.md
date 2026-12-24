# Tests fonctionnels — partie de Lamiae

Rédigé par **Lamiae**, exécuté par **Ilyass** avant chaque fusion (testeur croisé).
Cocher, et noter le problème dans la PR si un test échoue.

| Fait | Scénario | Résultat |
|---|---|---|
| [ ] | CU18 Ajouter, renommer, supprimer une catégorie | |
| [ ] | CU19 Bloquer puis réactiver un compte ; l'accès est retiré puis rétabli (RG3) | |
| [ ] | CU20 Modifier ou retirer une annonce ; l'action apparaît dans l'historique | |
| [ ] | CU20 Signaler une annonce comme client ou partenaire ; traiter ou retirer le signalement en administration | |
| [ ] | CU21 Consulter et filtrer les réservations par statut | |
| [ ] | BF-25 Consulter les périodes Premium actives, à venir et terminées | |
| [ ] | CU6 / CU12 Signaler un avis publié comme client ou partenaire ; le traiter ou le masquer en administration | |
| [ ] | CU6 / CU12 Évaluer après une location terminée seulement ; l'avis n'est publié qu'après les deux évaluations ou le délai (RG17, RG18) | |
| [ ] | Sécurité : ouvrir /admin en client ou partenaire → refusé ; envoyer un formulaire sans @csrf → erreur 419 | |

Tests automatiques : `php artisan test --filter=Lamiae`

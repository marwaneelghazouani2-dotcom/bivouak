# Tests fonctionnels — partie de Lamiae

Rédigé par **Lamiae**, exécuté par **Ilyass** avant chaque fusion (testeur croisé).
Cocher, et noter le problème dans la PR si un test échoue.

| Fait | Scénario | Résultat |
|---|---|---|
| [ ] | CU18 Ajouter, renommer, supprimer une catégorie | |
| [ ] | CU19 Bloquer un compte : il ne peut plus se connecter (RG3) | |
| [ ] | CU20 Supprimer une annonce signalée ; l'action apparaît dans l'historique | |
| [ ] | CU20 Masquer un avis client ou partenaire ; l'action apparaît dans l'historique | |
| [ ] | CU21 Vérifier les compteurs du tableau de bord | |
| [ ] | CU6 / CU12 Évaluer après une location terminée seulement ; l'avis n'est publié qu'après les deux évaluations ou le délai (RG17, RG18) | |
| [ ] | Sécurité : ouvrir /admin en client ou partenaire → refusé ; envoyer un formulaire sans @csrf → erreur 419 | |
| [ ] | Sécurité : ouvrir l'évaluation d'une réservation appartenant à un autre client → refus 403 | |
| [ ] | CU15 Exécuter `agent:evaluations` : formulaire initial puis relances J+2/J+5 | |
| [ ] | CU16 Exécuter `agent:publication-avis` : publication après accord ou délai | |
| [ ] | BF-48 Exécuter `agent:factures` : facture unique créée pour chaque réservation terminée | |
| [ ] | BF-55 Consulter et traiter une réclamation ; le statut passe à « traitée » | |

Tests automatiques : `php artisan test --filter=Lamiae`

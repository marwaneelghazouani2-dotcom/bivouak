# Tests fonctionnels — partie de Lina

Rédigé par **Lina**, exécuté par **Lamiae** avant chaque fusion (testeur croisé).
Cocher, et noter le problème dans la PR si un test échoue.

| Fait | Scénario | Résultat |
|---|---|---|
| [ ] | CU1 Recherche par ville, catégorie, prix et dates ; les annonces indisponibles n'apparaissent pas (RG10) | |
| [ ] | CU1 La carte affiche des points approximatifs, jamais l'adresse exacte (RG24) | |
| [ ] | BF-15 Ajouter puis retirer un favori sans recharger la page | |
| [ ] | BF-26 Le tableau de bord du partenaire affiche ses chiffres | |
| [ ] | Sécurité : publier un titre <script>alert(1)</script> : il doit s'afficher comme du texte | |

Tests automatiques : `php artisan test --filter=Lina`

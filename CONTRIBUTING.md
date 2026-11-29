# Travailler sur Bivouak avec Git

## Branches

```
main                 version remise (alpha, bêta, VF) — personne ne pousse dessus
develop              version commune — on y fusionne par pull request
feature/marouane  feature/lina  feature/lamiae  feature/ilyass  feature/taha
```

Une seule branche par personne, pour tout le projet.

## Chaque jour

```bash
git switch feature/<prenom>
git pull origin develop          # récupérer le travail fusionné des autres
# ... coder, tester ...
git add .
git commit -m "Recherche : filtre par catégorie (CU1)"
git push origin feature/<prenom>
```

## Livrer : pull request vers develop

1. Sur GitHub : *Pull request* de `feature/<prenom>` vers `develop`.
2. Relecteur : son testeur croisé (voir `docs/REPARTITION.md`).
3. Avant d'approuver : `php artisan test` passe, checklist `docs/tests-fonctionnels/` cochée, grille de sécurité vérifiée.
4. Fusion par Marouane avec **Create a merge commit** (pas *Squash*), aux points de fusion du soir.

## Règles

- On ne modifie que les fichiers dont on est propriétaire (en-tête `Propriétaire : …`).
- On ne renomme pas une route, une URL ou un format JSON sans prévenir l'équipe.
- Jamais de `.env`, de `vendor/` ni de mot de passe dans un commit.
- Message de commit : `Partie : ce qui a été fait (CU ou BF)`.

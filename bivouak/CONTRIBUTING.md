# Travailler sur le dépôt

Règle d'or : **une branche par personne, et chacun ne modifie que ses propres fichiers** (liste dans [docs/REPARTITION.md](docs/REPARTITION.md)). Deux personnes ne touchent jamais le même fichier, donc pas de conflit.

## Les branches

| Branche | Propriétaire |
| --- | --- |
| `main` | Version livrée (alpha, bêta, finale). Seul Marouane y fusionne. |
| `develop` | Version commune de l'équipe. On n'y pousse jamais directement. |
| `feature/agent-messagerie` | Marouane |
| `feature/espace-public` | Lina |
| `feature/espaces` | Lamiae |
| `feature/comptes-reservations` | Ilyass |
| `feature/annonces-admin` | Taha El Mouadan |

## Première fois

```bash
git clone https://github.com/<compte>/bivouak.git
cd bivouak
git checkout develop
git checkout -b feature/<votre-branche>
git push -u origin feature/<votre-branche>
```

## Chaque jour

```bash
git checkout feature/<votre-branche>
git pull origin develop          # récupérer le travail fusionné des autres
# ... coder dans VOS fichiers ...
git add .
git commit -m "feat(cu4): calcul du montant (RG11)"
git push
```

`git status` avant chaque commit : si un fichier d'un autre membre apparaît, annulez la modification (`git restore <fichier>`) et demandez-lui sur Slack.

## Intégrer son travail dans develop

Dès qu'une fonctionnalité marche (au moins 2 fois par semaine) :

1. Sur GitHub, **Pull Request** de votre branche vers `develop`.
2. Relecture par le binôme : Ilyass ↔ Taha El Mouadan (back-end), Lina ↔ Lamiae (front-end) ; Marouane relit l'agent.
3. Fusion avec **« Create a merge commit »** (pas « Squash », car la branche continue de vivre).
4. **Ne supprimez pas** votre branche : vous continuez à travailler dessus, après un `git pull origin develop`.

## Messages de commit

Format : `type(cuX): description au présent (BF / RG concernés)`

| Type | Usage |
| --- | --- |
| `feat` | nouvelle fonctionnalité |
| `fix` | correction de bug |
| `style` | mise en forme, CSS |
| `refactor` | réorganisation sans changement de comportement |
| `docs` | README, rapport, diagrammes |
| `test` | tests |

Exemples : `feat(cu1): filtre par ville en AJAX (BF-05)`, `fix(cu3): code 2FA expiré accepté (BF-04)`.

## Avant chaque Pull Request

- [ ] `git pull origin develop` fait
- [ ] Seuls **mes** fichiers sont modifiés (onglet « Files changed » de la PR)
- [ ] Ça fonctionne avec Docker (`docker compose up -d`)
- [ ] Pas de `var_dump`, `console.log` ni mot de passe oublié
- [ ] Requêtes préparées, `e()` dans les vues, jeton CSRF dans les formulaires

## Livrables

Marouane fusionne `develop` dans `main` : alpha le 4 déc., bêta le 11 déc., version finale le 16 déc.

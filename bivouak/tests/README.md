# Tests

Responsable : Taha El Mouadan.

- `Unitaires/` : règles métier isolées (RG9 chevauchement de dates, RG10 période, RG11 montant, RG20 notes, RG21 publication).
- `Fonctionnels/` : un scénario par cas d'utilisation (CU1 à CU21), à dérouler avant chaque livrable.

Modèle de scénario :

| CU | Étape | Données | Résultat attendu | OK ? |
| --- | --- | --- | --- | --- |
| CU4 | Réserver sur des dates déjà prises | 12 → 15 déc. | Message « dates indisponibles » (RG9) | |

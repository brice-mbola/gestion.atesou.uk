# V1.1.0 — comptes clients et fournisseurs (par rapport à V1.0.0)

Seuls les fichiers modifiés ou ajoutés par cette version sont dans la branche (voir le commit) ; cette liste les récapitule.

## Ajoutés
- `app/Controllers/CompteController.php`, `app/Models/Compte.php`
- `app/Views/compte/imprimer.php`, `journal.php`, `liste.php`
- `bin/test_registre.php`
- `database/upgrade_1_1.sql` (mise à niveau 1.0 → 1.1, conserve les données)

## Modifiés
- `app/Core/Auth.php`, `app/Models/Transaction.php`, `app/helpers.php`
- `app/Views/dashboard/index.php`, `app/Views/tiers/index.php`
- `database/gestion.sql` (schéma complet à jour)
- `rizerie-commun/install.sh` (option `--upgrade`), `VERSION`, `README-RIZERIE.md`

## Nouveautés
Commandes avec avance, chargements (stock sorti immédiatement), versements et paiements au niveau du compte, journal individuel avec « Reste » cumulatif (clients et fournisseurs), page « Crédits clients » et « Comptes fournisseurs », frais de docker/autres frais, achats au prix à confirmer, corrections et remboursements tracés, impression du registre.

## Impact sur les autres applications
- Transport : aucun changement de code.
- admin.atesou.uk : la table `transactions` reçoit de nouvelles colonnes (`commande_id`, `prix_a_confirmer`, `validation_fin`, …) et trois tables sont ajoutées (`commandes`, `versements`, `parametres`) ; compatibilité à vérifier avant déploiement.

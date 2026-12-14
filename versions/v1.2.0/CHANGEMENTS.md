# gestion 1.2.0 — catégories de clients et de fournisseurs (par rapport à 1.1.0)

## Ajoutés
- `database/upgrade_1_2.sql` : ajoute `tiers.categorie` (NOT NULL), classe les comptes existants (clients ayant des commandes ou du riz → « riz_blanc », fournisseurs de paddy → « paddy », les autres → « vente_simple » / « achat_simple »).

## Modifiés
- `database/gestion.sql` : colonne `categorie`, version 1.2.0.
- `app/Models/Tiers.php` : catégories (clients : vente simple, transport, vente de riz blanc ; fournisseurs : achat simple, achat de paddy), obligatoires à la création et à la modification.
- `app/Views/tiers/index.php` : choix de la catégorie, colonne Catégorie.
- `app/Controllers/TransactionController.php` / `app/Models/Transaction.php` : les ventes et achats simples ne proposent et n'acceptent que les comptes « vente simple » / « achat simple ». Le compte système « Autre » reste « vente simple » / « achat simple ».
- `app/Models/Compte.php` : commandes et chargements réservés aux clients « riz blanc » et aux fournisseurs « paddy » ; **prix à confirmer** = dernier prix connu du produit (modifiable ensuite par « Confirmer le prix ») au lieu de 0, donc le montant provisoire est compté et visible « (provisoire) » ; `aValider()`.
- `app/Controllers/DashboardController.php`, `app/Views/dashboard/index.php` : alerte « N opération(s) à valider ».
- `rizerie-commun/install.sh` : `--upgrade` applique 1.1 puis 1.2 ; les clients déjà utilisés par transport passent en catégorie Transport (nécessite `MYSQL_ROOT_PASSWORD` dans `.env`, sinon message pour le faire à la main).
- `rizerie-commun/VERSION`.

## Effets sur les autres applications
- transport.atesou.uk (version transport 1.1) : seuls les clients de catégorie Transport sont proposés dans les voyages.
- admin.atesou.uk : non modifié. Le prix provisoire est maintenant compté dans les créances clients ; les avances clients (excédent d'avance) restent à traiter.

## Test
Migration testée sur une base 1.1 avec données et sur une installation neuve ; création/refus de catégories, listes par catégorie, chargement refusé pour une mauvaise catégorie, prix provisoire = dernier prix (20 000 pour 10 kg à 2 000 puis 21 000 après confirmation à 2 100), refus sans prix antérieur, vente simple refusée pour un client « riz blanc ».

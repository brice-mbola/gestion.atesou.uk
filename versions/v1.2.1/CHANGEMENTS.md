# gestion 1.2.1 (par rapport à 1.2.0) — seuls les fichiers modifiés sont dans la branche

## Menu lisible sur téléphone
- `app/Views/layout.php` : bouton « Menu » qui déplie une liste verticale (gros boutons), formulaires sur une colonne.
- `app/Core/Auth.php` : 11 entrées (« Crédits clients » et « Comptes fournisseurs » fusionnés dans « Clients et fournisseurs »).

## Page unique « Clients et fournisseurs » (un seul solde)
- `app/Models/Tiers.php` (`listeComptes`, `suivi`), `app/Controllers/TiersController.php`, `app/Views/tiers/index.php`, `app/Views/tiers/show.php` : onglets clients / fournisseurs, filtres par catégorie, recherche, totaux (à recevoir, avances reçues, à payer, avances versées), solde calculé comme dans les comptes ; bouton « Journal » (riz blanc, paddy) ou « Détail » (autres).
- `app/Controllers/CompteController.php` : les anciennes pages renvoient vers la page fusionnée. `app/Views/dashboard/index.php` : liens mis à jour.

## Vente et achat : riz blanc et paddy sans chercher
- `app/Controllers/TransactionController.php`, `app/Views/transaction/index.php` : onglets Vente simple / Riz blanc / Transport (Achat simple / Paddy), recherche du client, création rapide, ouverture directe du formulaire de chargement.
- `app/Views/compte/journal.php` : ouverture du chargement depuis ce lien.

## Changement de type client ↔ fournisseur
- `app/Models/Tiers.php` : possible tant que la fiche n'a, au plus, qu'un solde initial ; le solde est inversé (correction, sans mouvement de caisse) ; l'ancienne ligne est annulée (visible dans l'historique). Solde initial négatif accepté (crédit).
- `app/Core/Database.php` : transactions imbriquées tolérées.

## Échéances regroupées
- `app/Models/Transaction.php` (`dueGroups`, `payGroup`), `app/Controllers/EcheanceController.php`, `app/Views/echeance/index.php` : une ligne par compte, échéance la plus ancienne, paiement unique réparti sur les opérations les plus anciennes, détail repliable.

## Installation
- `rizerie-commun/install.sh` : `--upgrade` applique aussi la mise à niveau de la base transport (sauvegarde puis colonnes tonnage, tarif, avance), de façon idempotente. `rizerie-commun/VERSION`.

## Tests
Conversion client → fournisseur (1 824 000 → −1 824 000, caisse non touchée), refus après une 2e opération, échéances (1 groupe, plus ancienne date, paiement partiel puis total, une seule ligne de caisse), pages sans erreur, mise à niveau simulée de 1.1 à 1.2.1 puis seconde exécution sans effet.

## Non modifié
admin.atesou.uk (avances clients à traiter plus tard).

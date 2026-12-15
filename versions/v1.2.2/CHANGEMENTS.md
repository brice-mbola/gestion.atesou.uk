# gestion 1.2.2 (par rapport à 1.2.1) — seuls les fichiers modifiés sont dans la branche

## Solde signé unique (client et fournisseur)
- Le solde est positif ou négatif, sans plancher à zéro. Client : positif = il nous doit, négatif = nous lui devons. Fournisseur : positif = nous lui devons, négatif = il nous doit.
- On ne parle plus de « dette » ni de « crédit » : partout « Solde » (affiché avec son signe, négatif en bleu) et un « Sens » (« Il nous doit » / « Nous lui devons » / « Soldé »).
- `app/helpers.php` (`sg()`), `app/Models/Compte.php` (`etat`), `app/Models/Tiers.php` (`totalSoldes`), `app/Controllers/TiersController.php`, vues `tiers/index`, `tiers/show`, `compte/journal`, `compte/liste`, `compte/imprimer`.
- Totaux : « Solde total clients » et « Solde total fournisseurs » = sommes algébriques. Rapport du jour : « Solde clients », « Solde fournisseurs », « Soldes en retard » (`app/Models/Report.php`).

## Calculs qui suivent le solde négatif
- Paiement groupé d'échéances (`Transaction::payGroup`, vue `echeance/index`) : un montant supérieur au dû est accepté (confirmation « le solde passera en négatif ») ; le surplus reste sur le compte.
- Le surplus s'impute automatiquement sur la prochaine opération (plus ancienne d'abord) ; un compte au solde négatif n'apparaît pas dans les échéances.
- Plafond de crédit : calculé sur le solde signé (un solde négatif réduit l'encours).

## Menu (CSS)
- `app/Views/layout.php` : onglets séparés par une bordure fine, onglet actif en blanc/gras, retour à la ligne propre ; téléphone : liste dépliable avec lignes séparées et page active en évidence ; transport identique.

## Tests locaux
Solde initial négatif, vente imputée sur le crédit, surpaiement (−5 000 puis imputé sur la vente suivante), échéance restante 3 000, fournisseur à −70 000, totaux, plafond ; 12 pages 200 sans erreur ; menu vérifié par capture (ordinateur et téléphone).

## Non modifié
admin.atesou.uk. Base de données : aucun changement de schéma.

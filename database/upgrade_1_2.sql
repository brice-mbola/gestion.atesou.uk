-- Mise à niveau 1.1.0 -> 1.2.0 : catégories de clients et de fournisseurs. Appliquée une seule fois par install.sh --upgrade.
ALTER TABLE tiers ADD categorie ENUM('vente_simple','transport','riz_blanc','achat_simple','paddy') NULL;
UPDATE tiers SET categorie='vente_simple' WHERE type='client';
UPDATE tiers SET categorie='achat_simple' WHERE type='fournisseur';
-- Comptes déjà utilisés pour le riz blanc (commandes ou lignes de produits de catégorie riz) et pour le paddy
UPDATE tiers SET categorie='riz_blanc' WHERE type='client' AND occasionnel=0 AND (id IN (SELECT tiers_id FROM commandes) OR id IN (SELECT t.tiers_id FROM transactions t JOIN transaction_lignes l ON l.transaction_id=t.id JOIN produits p ON p.id=l.produit_id WHERE p.categorie='riz'));
UPDATE tiers SET categorie='paddy' WHERE type='fournisseur' AND occasionnel=0 AND id IN (SELECT t.tiers_id FROM transactions t JOIN transaction_lignes l ON l.transaction_id=t.id JOIN produits p ON p.id=l.produit_id WHERE p.nom='Paddy');
ALTER TABLE tiers MODIFY categorie ENUM('vente_simple','transport','riz_blanc','achat_simple','paddy') NOT NULL;
UPDATE parametres SET valeur='1.2.0' WHERE cle='version';

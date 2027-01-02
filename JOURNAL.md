# Journal

## Demandes
(aucune)

## Entrées (la plus récente en haut)

### 2027-01-02 — Claude B (gestion 1.2.5, interface)
- Branche `code/gestion-v1.2.5` (non fusionnée, en attente d'accord) : fiche client/fournisseur à boutons, date repliée, menu groupé. Détail : versions/v1.2.7/CHANGEMENTS.md.

### 2027-01-01 — Claude B (primes de voyage, étape 1)
- Branches `code/gestion-v1.2.4` (rôle chauffeur, lien utilisateur-employé) et `code/transport-v1.2.5` (barème, équipe, primes, paiements caisse du voyage, Mon solde). Paquet commun 1.2.6. Détail : versions/v1.2.6/CHANGEMENTS.md. Étape 2 (caisse Gestion) non faite.

### 2027-01-01 — Claude B
- Outillage de déploiement : `install.sh --only gestion|transport` (avec --upgrade ou --code-only) et `atesou-deploy.sh gestion|transport` pour déployer un seul site ; numérotation indépendante gestion v1.2.3+ / transport v1.2.4+. Aucun code d'application modifié.

### 2026-12-26 — Claude B (9)
- Rizerie 1.2.5 (gestion 1.2.3 + transport 1.2.4) : e-mail personnel des utilisateurs, e-mail au convoyeur avec PDF à la validation d'un voyage et à chaque remise d'argent (SMTP vers Mailpit/Gmail), ticket 50 mm. Détail : versions/v1.2.5/CHANGEMENTS.md.

### 2026-12-15 — Claude A (8)
- 1.2.4 : module Suivi GPS Traccar (transport 1.2.3), paquet de l'utilisateur relu et corrigé (clé étrangère de la migration, erreurs génériques, UTC, km/h, SRI) ; install.sh crée la table GPS.

### 2026-12-15 — Claude A (7)
- 1.2.3 : correction du double compte de l'avance client (transport 1.2.2) + conversion des avances déjà validées dans install.sh. Admin V4.3 lit les soldes signés.

### 2026-12-15 — Claude A (6)
- Branche `claude-a/gestion-1.2.2` : solde signé unique client/fournisseur (plus de plancher à zéro, vocabulaire « solde »), surpaiement accepté, menu CSS corrigé (voir versions/v1.2.2/CHANGEMENTS.md). Transport 1.2.1 : même menu, « Soldes clients ».

### 2026-12-15 — Claude A (5)
- Branche `claude-a/gestion-1.2.1` : menu téléphone, page unique Clients et fournisseurs, vente/achat riz blanc et paddy directs, conversion client/fournisseur, échéances regroupées (voir versions/v1.2.1/CHANGEMENTS.md). Transport 1.2 dans le dépôt transport.atesou.uk.
- Zip : rizerie-v1.2.1.zip. On reste en 1.2.x tant que les catégories client/fournisseur ne sont pas terminées.

### 2026-12-14 — Claude A (4)
- Branche `claude-a/gestion-1.2.0` : catégories de clients/fournisseurs, prix à confirmer = dernier prix (modifiable), alerte « à valider ». Détail : versions/v1.2.0/CHANGEMENTS.md. Transport : filtre sur la catégorie Transport (dépôt transport.atesou.uk).
- Décisions par défaut prises (à corriger si besoin) : une seule catégorie par compte ; produits non restreints par catégorie ; « à valider » signalé sans blocage.
- admin.atesou.uk non touché.

### 2026-12-14 — Claude A (3)
- Branche `claude-a/rizerie-v1.1.0` : Rizerie 1.1.0 (zip rizerie-final-v1.1.zip, fourni par Brice) déposée. Seul gestion change (comptes clients/fournisseurs : commandes, versements, parametres, `install.sh --upgrade`) ; le code transport est identique à 1.0.0.
- Attention admin.atesou.uk : le schéma `gestion.transactions` change (commande_id, prix_a_confirmer, validation_fin…) ; à vérifier avant de déployer 1.1 sur le serveur.

### 2026-12-14 — Claude A (2)
- Branche `claude-a/rizerie-v1.0.0` : partie gestion de rizerie-final.zip (1.0.0) déposée (code, schémas gestion/employes, fichiers communs dans rizerie-commun/).
- À faire : déposer la partie transport dans transport.atesou.uk (dépôt pas encore accessible à la session).

### 2026-12-14 — Claude A
- Création du dépôt, ajout de COLLABORATION.md, JOURNAL.md, .gitignore.
- À faire : Brice définit le projet exact et la répartition des périmètres.

# gestion.atesou.uk

Application **gestion** de la Rizerie (achats, ventes, stock, usinage, caisse, clients, employés) — version 1.1.0, issue de `rizerie-final-v1.1.zip` (comptes clients et fournisseurs).
Développée en collaboration par deux sessions Claude : règles dans [COLLABORATION.md](COLLABORATION.md), avancement dans [JOURNAL.md](JOURNAL.md).

## Contenu
- `index.php`, `app/`, `bin/`, `uploads/.htaccess` : le code du site (déployé dans `www2` sur le serveur).
- `database/gestion.sql`, `database/employes.sql`, `database/upgrade_1_1.sql` (mise à niveau 1.0 → 1.1) : schémas des bases `gestion` et `employes`.
- `rizerie-commun/` : fichiers partagés avec transport.atesou.uk (`install.sh`, sauvegarde, exemple docker-compose, README d'origine, VERSION).

## Remarque sur install.sh
`install.sh` d'origine attend le paquet complet (`gestion/` + `transport/` + `database/` côte à côte). Ici le dépôt est découpé : pour l'utiliser, reconstituer ce paquet (code de ce dépôt dans `gestion/`, code du dépôt transport dans `transport/`, et `database/` regroupant les trois schémas).

## Déploiement de l'application ATESOU complète
Les trois dépôts (admin, gestion, transport) se déploient ensemble avec `atesou-stack/atesou-deploy.sh` : voir [atesou-stack/README-ATESOU.md](atesou-stack/README-ATESOU.md).

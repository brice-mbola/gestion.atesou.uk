# gestion.atesou.uk

Application **gestion** de la Rizerie (achats, ventes, stock, usinage, caisse, clients, employés) — version 1.0.0 (2026-12-09), issue de `rizerie-final.zip`.
Développée en collaboration par deux sessions Claude : règles dans [COLLABORATION.md](COLLABORATION.md), avancement dans [JOURNAL.md](JOURNAL.md).

## Contenu
- `index.php`, `app/`, `bin/`, `uploads/.htaccess` : le code du site (déployé dans `www2` sur le serveur).
- `database/gestion.sql`, `database/employes.sql` : schémas des bases `gestion` et `employes`.
- `rizerie-commun/` : fichiers partagés avec transport.atesou.uk (`install.sh`, sauvegarde, exemple docker-compose, README d'origine, VERSION).

## Remarque sur install.sh
`install.sh` d'origine attend le paquet complet (`gestion/` + `transport/` + `database/` côte à côte). Ici le dépôt est découpé : pour l'utiliser, reconstituer ce paquet (code de ce dépôt dans `gestion/`, code du dépôt transport dans `transport/`, et `database/` regroupant les trois schémas).

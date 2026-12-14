# Gestion de rizerie — version finale 1.0.0
Trois applications dans une installation : **gestion** (achats, ventes, stock, usinage, caisse, clients, employés), **transport** (camions, voyages, caisses de déplacement) et leurs trois bases (`gestion`, `transport`, `employes`).

## Installer (une commande)
```
unzip rizerie-final.zip -d /tmp && sudo bash /tmp/rizerie/install.sh
```
Le script : vérifie votre docker-compose (services `db`, `web2`, `web3`), crée les mots de passe manquants dans `.env`, crée les trois bases et leurs utilisateurs, importe les schémas, copie le code dans `www2` (gestion) et `www3` (transport), branche les variables d'environnement (`docker-compose.override.yml`), crée le compte administrateur et contrôle les connexions.
Aucune migration à enchaîner : les schémas sont complets.

Options : `--reset` (tout effacer et réinstaller, sauvegarde automatique avant) · `--code-only` (mise à jour du code seul, bases intouchées) · un dossier en argument si votre docker-compose n'est pas dans `/srv/docker/apache-php-mysql`.

## Sauvegarde
`./rizerie-backup.sh` (copié par l'installation) sauvegarde les 3 bases ; à planifier avec cron.

## Rôles
administrateur (tout) · comptable (achats, ventes, caisse, clients, employés) · stockage (usinage, stock) · convoyeur (site transport).

## Site Actionnaires (admin.atesou.uk)
Ce site exploite les mêmes données (lecture de gestion, écritures dans gestion.caisse). `--reset` refuse de s'exécuter si la base `actionnaires` existe, pour ne pas désynchroniser les comptes des actionnaires de la caisse commune.

## Version 1.1 — comptes clients et fournisseurs
Mise à niveau d'une installation 1.0 en une commande, données conservées (sauvegarde automatique avant) :
```
unzip -o rizerie-final-v1.1.zip -d /tmp && sudo bash /tmp/rizerie/install.sh --upgrade
```
Nouveautés : commandes avec avance, chargements (stock sorti immédiatement), versements et paiements au niveau du compte, journal individuel avec « Reste » cumulatif (clients et fournisseurs), page « Crédits clients » (tableau de bord) et « Comptes fournisseurs », frais de docker/autres frais, achats au prix à confirmer, corrections et remboursements tracés, impression du registre.
Test de réception sans base : `docker compose exec web2 php /var/www/html/bin/test_registre.php`.

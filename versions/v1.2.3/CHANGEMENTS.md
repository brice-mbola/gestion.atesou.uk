# Rizerie 1.2.3 (gestion 1.2.2 inchangé + transport 1.2.2)
- `rizerie-commun/install.sh` : `--upgrade` convertit les avances de clients déjà validées (paiement espèces → correction de solde, sans caisse) avec `database/upgrade_avance_1_2_3.sql` du dépôt transport ; idempotent ; nécessite MYSQL_ROOT_PASSWORD dans `.env`, sinon avertissement.
- `rizerie-commun/VERSION`.
- Code gestion : aucun changement ; sauvegardes automatiques comme avant.
Raison : l'avance recue par le convoyeur était comptée dans la caisse de gestion et dans la caisse du convoyeur.

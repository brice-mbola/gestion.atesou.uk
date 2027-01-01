-- gestion 1.2.4 : rôle « chauffeur » et lien facultatif utilisateur -> fiche employé (base employes). Idempotent.
ALTER TABLE users MODIFY COLUMN role ENUM('admin','comptable','stockage','convoyeur','chauffeur') NOT NULL;
SET @c=(SELECT COUNT(*) FROM information_schema.columns WHERE table_schema=DATABASE() AND table_name='users' AND column_name='employe_id');
SET @s=IF(@c=0,'ALTER TABLE users ADD COLUMN employe_id INT NULL','SELECT 1');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

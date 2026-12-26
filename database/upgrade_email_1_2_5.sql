-- gestion 1.2.3 : adresse e-mail personnelle de chaque utilisateur (idempotent : ne fait rien si la colonne existe déjà).
SET @c=(SELECT COUNT(*) FROM information_schema.columns WHERE table_schema=DATABASE() AND table_name='users' AND column_name='email');
SET @s=IF(@c=0,'ALTER TABLE users ADD COLUMN email VARCHAR(160) NULL','SELECT 1');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

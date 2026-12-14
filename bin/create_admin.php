<?php
// Création du premier administrateur (appelé par install.sh) : ADMIN_LOGIN et ADMIN_PASSWORD en variables d'environnement
if(PHP_SAPI!=='cli') exit('CLI uniquement');
define('ROOT',dirname(__DIR__));
spl_autoload_register(function($c){ foreach(['Core','Models'] as $d){ $f=ROOT."/app/$d/$c.php"; if(is_file($f)){ require $f; return; } } });
require ROOT.'/app/helpers.php';
if(User::count()>0) exit("Des utilisateurs existent déjà : aucun compte créé.\n");
try{ User::create((string)getenv('ADMIN_LOGIN'),(string)getenv('ADMIN_LOGIN'),(string)getenv('ADMIN_PASSWORD'),'admin'); echo "Administrateur créé.\n"; }
catch(Throwable $e){ fwrite(STDERR,'Échec : '.$e->getMessage()."\n"); exit(1); }

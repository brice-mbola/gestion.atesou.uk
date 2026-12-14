<?php
// Test de réception SANS base de données : recalcule les registres d'exemple (client et fournisseur) et les compare aux soldes attendus.
// Usage : php bin/test_registre.php
define('ROOT',dirname(__DIR__));
spl_autoload_register(function($c){ foreach(['Core','Models'] as $d){ $f=ROOT."/app/$d/$c.php"; if(is_file($f)){ require $f; return; } } });
require ROOT.'/app/helpers.php';
$ok=true; $t=function($nom,$cond) use(&$ok){ echo ($cond?'  OK     ':'  ECHEC  ').$nom."\n"; if(!$cond) $ok=false; };
$eq=function($a,$b){ if(array_keys($a)!==array_keys($b)) return false; foreach($a as $i=>$x) if(abs($x-$b[$i])>0.005) return false; return true; };
$e=function($date,$ordre,$id,$delta){ return ['date'=>"2026-11-$date",'ordre'=>$ordre,'id'=>$id,'delta'=>$delta]; };
// ---- registre CLIENT (exemple fourni) : commande+avance, chargement, paiement, achats de son au prix à confirmer (sans effet sur le solde)
$cl=[$e('02',1,1,-10000000),$e('04',3,2,31850000),$e('05',5,3,-15000000),$e('06',3,4,0),$e('09',1,5,-8000000),$e('11',3,6,32240000),$e('12',5,7,-18000000),$e('13',3,8,0),
     $e('16',1,9,-9000000),$e('18',3,10,31850000),$e('19',5,11,-20000000),$e('20',3,12,0),$e('23',1,13,-10000000),$e('25',3,14,32240000),$e('26',5,15,-22000000),$e('27',3,16,0),$e('28',3,17,0)];
$att=[-10000000,21850000,6850000,6850000,-1150000,31090000,13090000,13090000,4090000,35940000,15940000,15940000,5940000,38180000,16180000,16180000,16180000];
shuffle($cl); $res=array_column(Compte::cumul($cl),'reste');
$t('registre client : 17 soldes cumulatifs identiques à l\'exemple (final 16 180 000 Ar)',$eq(array_values($res),$att));
// ---- registre FOURNISSEUR (avances sur paddy, nouvelle fiche à chaque chargement, crédit reporté)
$fo=[$e('03',2,1,-6000000),$e('06',3,2,6500000),$e('07',5,3,-500000),$e('10',2,4,-8000000),$e('14',3,5,6400000),$e('17',2,6,-4000000),$e('20',2,7,0),$e('20',3,8,8100000),$e('22',5,9,-1500000),$e('24',3,10,5360000),$e('25',5,11,-3000000)];
$af=[-6000000,500000,0,-8000000,-1600000,-5600000,-5600000,2500000,1000000,6360000,3360000];
shuffle($fo); $rf=array_column(Compte::cumul($fo),'reste');
$t('registre fournisseur : 11 soldes cumulatifs (final 3 360 000 Ar à payer)',$eq(array_values($rf),$af));
// ---- répartition des avances / versements sur les opérations (cohérence avec le site Actionnaires)
$tx=[['id'=>1,'reste'=>31850000],['id'=>2,'reste'=>32240000]];
$t('répartition : 10 000 000 sur 2 chargements',$eq(Compte::allouer($tx,10000000),[1=>10000000,2=>0]));
$t('répartition : 40 000 000 sur 2 chargements',$eq(Compte::allouer($tx,40000000),[1=>31850000,2=>8150000]));
$t('répartition : crédit nul ou négatif = rien',$eq(Compte::allouer($tx,-5),[1=>0,2=>0]));
$t('états du compte client / fournisseur',Compte::etat(5,'client')==='Débiteur'&&Compte::etat(-5,'client')==='Créditeur'&&Compte::etat(0,'fournisseur')==='Équilibré'&&Compte::etat(5,'fournisseur')==='À payer'&&Compte::etat(-5,'fournisseur')==='Crédit fournisseur');
$t('affichage 125 kg en sacs de 50 kg',qte_fmt(125,'kg','sac',50)==='125 kg (2 sacs + 25 kg)');
echo $ok?"\nTOUS LES TESTS PASSENT\n":"\nDES TESTS ÉCHOUENT\n"; exit($ok?0:1);

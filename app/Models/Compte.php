<?php
class Compte {   // compte individuel d'un client ou d'un fournisseur : journal chronologique, solde cumulatif
  // ---------- fonctions pures (testables sans base : bin/test_registre.php) ----------
  static function cumul(array $ev){
    usort($ev,function($a,$b){ return [$a['date'],$a['ordre'],$a['id']]<=>[$b['date'],$b['ordre'],$b['id']]; });
    $s=0; foreach($ev as &$e){ $s=round($s+$e['delta'],2); $e['reste']=$s; } unset($e); return $ev; }
  static function allouer(array $tx,$pool){   // répartit un crédit (avances, versements) sur les opérations non payées, dans l'ordre chronologique
    $out=[]; $pool=max(0,round($pool,2));
    foreach($tx as $t){ $a=max(0,min($pool,$t['reste'])); $out[$t['id']]=round($a,2); $pool=round($pool-$a,2); } return $out; }
  static function etat($solde,$type){ if($solde>0.005) return $type==='client'?'Il nous doit':'Nous lui devons'; if($solde<-0.005) return $type==='client'?'Nous lui devons':'Il nous doit'; return 'Soldé'; }   // sens du solde signé : client + = il nous doit ; fournisseur + = nous lui devons
  static function enKg($pid,$q,$u){ $q=(float)$q; if($u==='tonne') return round($q*1000,2);
    if($u==='cond'){ $cq=(float)Database::val('SELECT cond_qte FROM produits WHERE id=?',[$pid]); if($cq<=0) throw new Exception("Ce produit n'a pas de conditionnement"); return round($q*$cq,2); } return round($q,2); }
  // ---------- soldes ----------
  static function solde($tid){ return (float)Database::val("SELECT COALESCE((SELECT SUM(montant) FROM transactions WHERE tiers_id=? AND statut='valide'),0)
    -COALESCE((SELECT SUM(p.montant) FROM paiements p JOIN transactions t ON t.id=p.transaction_id WHERE t.tiers_id=? AND t.statut='valide'),0)
    -COALESCE((SELECT SUM(CASE WHEN type='remboursement' THEN -montant ELSE montant END) FROM versements WHERE tiers_id=? AND statut='valide'),0)",[$tid,$tid,$tid]); }
  static function recalcul($tid){   // garde transactions.paye cohérent (lu par le site Actionnaires) : paiements directs + versements répartis
    $tx=Database::all("SELECT t.id,t.montant,COALESCE((SELECT SUM(p.montant) FROM paiements p WHERE p.transaction_id=t.id),0) pay FROM transactions t WHERE t.tiers_id=? AND t.statut='valide' ORDER BY t.date,t.id",[$tid]);
    $pool=(float)Database::val("SELECT COALESCE(SUM(CASE WHEN type='remboursement' THEN -montant ELSE montant END),0) FROM versements WHERE tiers_id=? AND statut='valide'",[$tid]);
    $l=[]; foreach($tx as $t) $l[]=['id'=>$t['id'],'reste'=>max(0,round($t['montant']-$t['pay'],2))];
    $a=self::allouer($l,$pool);
    foreach($tx as $t){ $np=round($t['pay']+$a[$t['id']],2); Database::run('UPDATE transactions SET paye=? WHERE id=? AND paye<>?',[$np,$t['id'],$np]); } }
  static function resume($tid,$cl){ $r=Database::one("SELECT COALESCE((SELECT SUM(l.qte) FROM transaction_lignes l JOIN transactions t ON t.id=l.transaction_id WHERE t.tiers_id=? AND t.statut='valide'),0) charge",[$tid]);
    $s=self::solde($tid); $t=$cl?'client':'fournisseur'; return ['charge'=>(float)$r['charge'],'solde'=>$s,'etat'=>self::etat($s,$t)]; }
  static function liste($type,$q=''){ $w=$q!==''?' AND (x.nom LIKE ? OR x.telephone LIKE ?)':''; $p=[$type]; if($q!==''){ $p[]="%$q%"; $p[]="%$q%"; }
    $rows=Database::all("SELECT x.id,x.nom,x.telephone,x.photo,
      COALESCE((SELECT SUM(l.qte) FROM transaction_lignes l JOIN transactions t ON t.id=l.transaction_id WHERE t.tiers_id=x.id AND t.statut='valide'),0) charge,
      COALESCE((SELECT SUM(t.montant) FROM transactions t WHERE t.tiers_id=x.id AND t.statut='valide'),0) facture,
      COALESCE((SELECT SUM(p.montant) FROM paiements p JOIN transactions t ON t.id=p.transaction_id WHERE t.tiers_id=x.id AND t.statut='valide'),0)
      +COALESCE((SELECT SUM(CASE WHEN v.type='remboursement' THEN -v.montant ELSE v.montant END) FROM versements v WHERE v.tiers_id=x.id AND v.statut='valide'),0) recu
      FROM tiers x WHERE x.type=? AND x.occasionnel=0$w ORDER BY x.nom",$p);
    foreach($rows as &$r){ $r['solde']=round($r['facture']-$r['recu'],2); $r['etat']=self::etat($r['solde'],$type); } return $rows; }
  static function commandes($tid){ return Database::all("SELECT c.*,p.nom produit,COALESCE((SELECT SUM(l.qte) FROM transaction_lignes l JOIN transactions t ON t.id=l.transaction_id WHERE t.commande_id=c.id AND t.statut='valide' AND l.produit_id=c.produit_id),0) charge FROM commandes c JOIN produits p ON p.id=c.produit_id WHERE c.tiers_id=? ORDER BY c.date DESC,c.id DESC",[$tid]); }
  // ---------- journal chronologique ----------
  static function journal($tid){
    $t=Tiers::find($tid); $cl=$t['type']==='client'; $ev=[];
    $mk=function($d,$o,$id,$kind,$ref,$act,$verse,$qte,$prix,$delta){ return ['date'=>$d,'ordre'=>$o,'id'=>$id,'kind'=>$kind,'ref'=>$ref,'action'=>$act,'verse'=>$verse,'qte'=>$qte,'prix'=>$prix,'delta'=>$delta]; };
    $cmds=[]; if($cl) foreach(Database::all("SELECT c.*,p.nom produit FROM commandes c JOIN produits p ON p.id=c.produit_id WHERE c.tiers_id=?",[$tid]) as $c) $cmds[$c['id']]=$c;
    $av=[]; $vs=Database::all("SELECT * FROM versements WHERE tiers_id=? AND statut='valide'",[$tid]);
    foreach($vs as $k=>$v) if($v['type']==='avance'&&$v['commande_id']&&isset($cmds[$v['commande_id']])&&$cmds[$v['commande_id']]['date']===$v['date']){ $av[$v['commande_id']]=($av[$v['commande_id']]??0)+$v['montant']; unset($vs[$k]); }
    foreach($cmds as $c){ $a=$av[$c['id']]??0; $ev[]=$mk($c['date'],1,$c['id'],'commande',$c['id'],'Commande '.mb_strtolower($c['produit']).($c['statut']==='annulee'?' (annulée)':($c['statut']==='soldee'?' (soldée)':'')),$a>0?'Avance reçue : '.ar($a):'—',qte_fmt($c['qte'],'kg').' commandés',num($c['prix']).' Ar/kg',-$a); }
    foreach(Database::all("SELECT t.*,(SELECT GROUP_CONCAT(p.nom SEPARATOR ', ') FROM transaction_lignes l JOIN produits p ON p.id=l.produit_id WHERE l.transaction_id=t.id) produits,(SELECT SUM(l.qte) FROM transaction_lignes l WHERE l.transaction_id=t.id) qte,(SELECT MIN(l.prix) FROM transaction_lignes l WHERE l.transaction_id=t.id) pmin,(SELECT MAX(l.prix) FROM transaction_lignes l WHERE l.transaction_id=t.id) pmax,(SELECT MIN(u.symbole) FROM transaction_lignes l JOIN produits p ON p.id=l.produit_id JOIN unites u ON u.id=p.unite_id WHERE l.transaction_id=t.id) sym FROM transactions t WHERE t.tiers_id=? AND t.statut='valide'",[$tid]) as $r){
      $num=Transaction::numero($r['type'],$r['date'],$r['id']);
      $act=$r['libelle']?:($r['produits']==='Son'?'Achat de son':'Chargement '.mb_strtolower((string)$r['produits']));
      $act.=' - '.$num.($r['prix_a_confirmer']?' (prix à confirmer)':'').($r['validation_fin']?'':' (à valider)');
      $d=$r['confirme_le']?:$r['date']; $o=($r['libelle']==='Solde initial')?0:($r['produits']?3:4);
      $ev[]=$mk($d,$o,$r['id'],'transaction',$r['id'],$act,($cl?'Facturé : ':'Valeur chargée : ').ar($r['montant']).($r['prix_a_confirmer']?' (provisoire)':''),$r['qte']!==null?qte_fmt($r['qte'],$r['sym']):'—',$r['prix_a_confirmer']?'Prix à confirmer'.($r['pmin']!==null&&$r['pmin']>0?' (provisoire '.num($r['pmin']).')':''):($r['pmin']!==null&&$r['pmin']==$r['pmax']?num($r['pmin']).' Ar/'.$r['sym']:'—'),(float)$r['montant']); $k=count($ev)-1; $ev[$k]['conf']=(int)$r['prix_a_confirmer']; $ev[$k]['aval']=$r['validation_fin']?0:1; }
    foreach(Database::all("SELECT p.*,t.type ttype,t.date tdate FROM paiements p JOIN transactions t ON t.id=p.transaction_id WHERE t.tiers_id=? AND t.statut='valide'",[$tid]) as $p)
      $ev[]=$mk($p['date'],5,$p['id'],'paiement',$p['transaction_id'],'Paiement - '.Transaction::numero($p['ttype'],$p['tdate'],$p['transaction_id']),($cl?'Reçus : ':'Versés : ').ar($p['montant']),'—','—',-(float)$p['montant']);
    foreach($vs as $v){ $m=(float)$v['montant']; $map=['avance'=>[2,$cl?'Avance reçue':'Avance versée',($cl?'Avance reçue : ':'Avance versée : ').ar($m),-$m],'paiement'=>[5,'Paiement',($cl?'Reçus : ':'Versés : ').ar($m),-$m],'remboursement'=>[6,'Remboursement','Remboursé : '.ar($m),+$m],'correction'=>[7,'Correction (crédit)','Crédit : '.ar($m),-$m]][$v['type']];
      $ev[]=$mk($v['date'],$map[0],$v['id'],'versement',$v['id'],$map[1].($v['motif']?' - '.$v['motif']:''),$map[2],'—','—',$map[3]); }
    return self::cumul($ev); }
  // ---------- opérations ----------
  private static function ajouterVersement($t,$type,$m,$d,$mode,$ref,$motif,$cid,$uid){
    $cl=$t['type']==='client'; $caisseId=null;
    if($type!=='correction'){ $entree=$cl?($type!=='remboursement'):($type==='remboursement'); $cp=$mode==='especes'?'especes':'virtuelle';
      if(!$entree&&$m>Caisse::solde($cp)+0.001) throw new Exception('Solde insuffisant en caisse '.($cp==='especes'?'espèces':'virtuelle').' : '.nb(Caisse::solde($cp)));
      $caisseId=Database::run('INSERT INTO caisse(date,type,montant,motif,user_id,mode) VALUES(?,?,?,?,?,?)',[$d,$entree?'entree':'sortie',$m,mb_substr(ucfirst($type).' '.($cl?'client':'fournisseur').' - '.$t['nom'],0,190),$uid,$mode]); }
    Database::run('INSERT INTO versements(tiers_id,commande_id,date,type,montant,mode,reference,motif,caisse_id,user_id) VALUES(?,?,?,?,?,?,?,?,?,?)',[$t['id'],$cid,$d,$type,$m,$type==='correction'?null:$mode,$ref?:null,$motif?:null,$caisseId,$uid]); }
  static function versement($tid,$p,$uid){ $t=Tiers::find($tid); if(!$t||$t['occasionnel']) throw new Exception('Compte introuvable');
    $type=$p['type']??''; if(!in_array($type,['avance','paiement','remboursement','correction'])) throw new Exception('Type invalide');
    $m=round((float)($p['montant']??0),2); $d=trim($p['date']??''); $motif=trim($p['motif']??''); $cid=(int)($p['commande_id']??0)?:null;
    if($m<=0||!strtotime($d)) throw new Exception('Montant et date sont obligatoires'); if(in_array($type,['remboursement','correction'])&&$motif==='') throw new Exception('Le motif est obligatoire');
    if($cid&&!Database::val('SELECT id FROM commandes WHERE id=? AND tiers_id=?',[$cid,$tid])) throw new Exception('Commande introuvable');
    Database::tx(function() use($t,$type,$m,$d,$p,$motif,$cid,$uid){ self::ajouterVersement($t,$type,$m,$d,mode_ok($p['mode']??''),trim($p['reference']??''),$motif,$cid,$uid); self::recalcul($t['id']); }); }
  static function annulerVersement($tid,$vid,$motif,$uid){ $motif=trim($motif); if($motif==='') throw new Exception("Le motif d'annulation est obligatoire");
    Database::tx(function() use($tid,$vid,$motif,$uid){
      $v=Database::one('SELECT * FROM versements WHERE id=? AND tiers_id=? FOR UPDATE',[$vid,$tid]); if(!$v) throw new Exception('Versement introuvable'); if($v['statut']==='annule') throw new Exception('Déjà annulé');
      if($v['caisse_id']&&($c=Database::one('SELECT * FROM caisse WHERE id=?',[$v['caisse_id']])))
        Database::run('INSERT INTO caisse(date,type,montant,motif,user_id,mode) VALUES(CURDATE(),?,?,?,?,?)',[$c['type']==='entree'?'sortie':'entree',$c['montant'],mb_substr("Annulation versement n° $vid : $motif",0,190),$uid,$c['mode']]);
      Database::run("UPDATE versements SET statut='annule',annule_le=NOW(),annule_par=?,annule_motif=? WHERE id=?",[$uid,$motif,$vid]); self::recalcul($tid); }); }
  static function commande($tid,$p,$uid){ $t=Tiers::find($tid); if(!$t||$t['type']!=='client'||$t['occasionnel']) throw new Exception('Les commandes concernent les clients enregistrés');
    $pid=(int)($p['produit_id']??0); $kg=self::enKg($pid,$p['qte']??0,$p['unite']??'base'); $prix=round((float)($p['prix']??0),2); $d=trim($p['date']??''); $av=round((float)($p['avance']??0),2);
    if($pid<=0||$kg<=0||$prix<=0||!strtotime($d)) throw new Exception('Produit, quantité, prix et date sont obligatoires');
    Database::tx(function() use($t,$pid,$kg,$prix,$d,$av,$p,$uid){ $cid=Database::run('INSERT INTO commandes(tiers_id,date,produit_id,qte,prix,user_id) VALUES(?,?,?,?,?,?)',[$t['id'],$d,$pid,$kg,$prix,$uid]);
      if($av>0) self::ajouterVersement($t,'avance',$av,$d,mode_ok($p['mode']??''),trim($p['reference']??''),'',$cid,$uid); self::recalcul($t['id']); }); }
  static function commandeStatut($tid,$cid,$statut,$motif,$uid){ if(!in_array($statut,['ouverte','soldee','annulee'])) throw new Exception('Statut invalide'); $motif=trim($motif);
    if($statut==='annulee'&&$motif==='') throw new Exception("Le motif d'annulation est obligatoire (l'avance reste en crédit du client)");
    if(!Database::val('SELECT id FROM commandes WHERE id=? AND tiers_id=?',[$cid,$tid])) throw new Exception('Commande introuvable');
    Database::run('UPDATE commandes SET statut=?,annule_motif=? WHERE id=?',[$statut,$statut==='annulee'?$motif:null,$cid]); }
  static function chargement($tid,$p,$uid){ $t=Tiers::find($tid); if(!$t||$t['occasionnel']) throw new Exception('Compte introuvable'); $type=$t['type']==='client'?'vente':'achat';
    if($t['categorie']!==($t['type']==='client'?'riz_blanc':'paddy')) throw new Exception($t['type']==='client'?'Les chargements concernent les clients « Vente de riz blanc » (modifiez la catégorie de la fiche si besoin)':'Les chargements concernent les fournisseurs « Achat de paddy » (modifiez la catégorie de la fiche si besoin)');
    $pid=(int)($p['produit_id']??0); $kg=self::enKg($pid,$p['qte']??0,$p['unite']??'base'); $prix=round((float)($p['prix']??0),2); $conf=!empty($p['a_confirmer']); $ps=round((float)($p['prix_surplus']??0),2);
    $cid=(int)($p['commande_id']??0)?:null; if($conf&&$prix<=0){ $prix=self::dernierPrix($pid,$type); if($prix<=0) throw new Exception('Aucun prix antérieur pour ce produit : indiquez un prix provisoire'); }   // prix à confirmer : dernier prix connu, modifiable ensuite par « Confirmer le prix »
    $lignes=[['produit_id'=>$pid,'qte'=>$kg,'prix'=>$prix,'unite'=>'base']];
    if($cid){ $c=Database::one('SELECT * FROM commandes WHERE id=? AND tiers_id=?',[$cid,$tid]); if(!$c) throw new Exception('Commande introuvable');
      if(!$conf&&$ps>0&&$c['produit_id']==$pid){ $ch=(float)Database::val("SELECT COALESCE(SUM(l.qte),0) FROM transaction_lignes l JOIN transactions t ON t.id=l.transaction_id WHERE t.commande_id=? AND t.statut='valide' AND l.produit_id=?",[$cid,$pid]);
        $rest=max(0,$c['qte']-$ch); if($kg>$rest&&$rest>0) $lignes=[['produit_id'=>$pid,'qte'=>$rest,'prix'=>$prix,'unite'=>'base'],['produit_id'=>$pid,'qte'=>round($kg-$rest,2),'prix'=>$ps,'unite'=>'base']];
        elseif($rest<=0) $lignes[0]['prix']=$ps; } }
    if(!$conf&&$prix<=0) throw new Exception('Indiquez le prix (ou cochez « prix à confirmer »)');
    Transaction::create($type,['tiers_id'=>$tid,'date'=>$p['date']??'','lignes'=>$lignes,'paye'=>0],['sans_echeance'=>true,'commande_id'=>$cid,'a_confirmer'=>$conf,'validation_fin'=>0,'solde_cumulatif'=>true]); }
  static function dernierPrix($pid,$type){ return (float)Database::val("SELECT l.prix FROM transaction_lignes l JOIN transactions t ON t.id=l.transaction_id WHERE l.produit_id=? AND t.type=? AND t.statut='valide' AND t.prix_a_confirmer=0 AND l.prix>0 ORDER BY t.date DESC,t.id DESC LIMIT 1",[$pid,$type]); }
  static function aValider(){ return (int)Database::val("SELECT COUNT(*) FROM transactions WHERE statut='valide' AND validation_fin=0"); }
  static function frais($tid,$p,$uid){ $t=Tiers::find($tid); if(!$t||$t['occasionnel']) throw new Exception('Compte introuvable');
    $lib=($p['nature']??'')==='docker'?'Frais de docker/manutention':'Autre frais : '.trim($p['libelle']??''); $m=round((float)($p['montant']??0),2); $d=trim($p['date']??'');
    if(($p['nature']??'')!=='docker'&&trim($p['libelle']??'')==='') throw new Exception('Précisez le libellé du frais'); if($m<=0||!strtotime($d)) throw new Exception('Montant et date sont obligatoires');
    Database::tx(function() use($t,$lib,$m,$d){ Database::run('INSERT INTO transactions(type,date,tiers_id,montant,paye,libelle,validation_fin) VALUES(?,?,?,?,0,?,0)',[$t['type']==='client'?'vente':'achat',$d,$t['id'],$m,mb_substr($lib,0,200)]); self::recalcul($t['id']); }); }
  static function confirmerPrix($tid,$txid,$prix,$uid){ $prix=round($prix,2); if($prix<=0) throw new Exception('Prix invalide');
    Database::tx(function() use($tid,$txid,$prix){ $t=Database::one("SELECT * FROM transactions WHERE id=? AND tiers_id=? AND statut='valide' AND prix_a_confirmer=1 FOR UPDATE",[$txid,$tid]); if(!$t) throw new Exception('Opération introuvable ou prix déjà confirmé');
      Database::run('UPDATE transaction_lignes SET prix=?,montant=ROUND(qte*?,2) WHERE transaction_id=?',[$prix,$prix,$txid]);
      $mt=(float)Database::val('SELECT COALESCE(SUM(montant),0) FROM transaction_lignes WHERE transaction_id=?',[$txid]);
      Database::run('UPDATE transactions SET montant=?,prix_a_confirmer=0,confirme_le=CURDATE() WHERE id=?',[$mt,$txid]); self::recalcul($tid); }); }
  static function validerFin($tid,$txid,$uid){ $n=Database::val("SELECT id FROM transactions WHERE id=? AND tiers_id=? AND statut='valide' AND validation_fin=0",[$txid,$tid]); if(!$n) throw new Exception('Opération introuvable ou déjà validée');
    Database::run('UPDATE transactions SET validation_fin=1,valide_par=?,valide_le=NOW() WHERE id=?',[$uid,$txid]); }
}

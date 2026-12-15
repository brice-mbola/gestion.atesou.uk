<?php
class Transaction {
  const RESUME = 'COALESCE((SELECT GROUP_CONCAT(p.nom SEPARATOR ", ") FROM transaction_lignes l JOIN produits p ON p.id=l.produit_id WHERE l.transaction_id=t.id),t.libelle)';
  static function numero($type,$date,$id){ return ($type==='vente'?'F':'A').'-'.substr($date,0,4).'-'.str_pad($id,5,'0',STR_PAD_LEFT); }
  static function withNumero($rows){ foreach($rows as &$r) $r['numero']=self::numero($r['type'],$r['date'],$r['id']); return $rows; }
  static function create($type,$p,$opts=[]){
    $tt=$type==='vente'?'client':'fournisseur'; $d=$p['date']??''; $mode=mode_ok($p['mode']??''); $pay=(float)($p['paye']??0); $lines=[];
    foreach(($p['lignes']??[]) as $l){ $pid=(int)($l['produit_id']??0); $q=(float)($l['qte']??0); $pr=(float)($l['prix']??0);
      if($pid>0&&($l['unite']??'base')==='cond'){ $cq=(float)Database::val('SELECT cond_qte FROM produits WHERE id=?',[$pid]); if($cq<=0) throw new Exception("Ce produit n'a pas de conditionnement"); $q=round($q*$cq,2); }
      if($pid>0&&($l['unite']??'')==='tonne'){ $q=round($q*1000,2); } if($q==0&&$pr==0) continue; if($pid<=0||$q<=0||$pr<0) throw new Exception('Ligne invalide : produit, quantité supérieure à 0 et prix requis');
      $lines[]=['pid'=>$pid,'q'=>$q,'pr'=>$pr,'m'=>round($q*$pr,2)]; }
    if(!$lines) throw new Exception('Ajoutez au moins un produit'); if(!strtotime($d)) throw new Exception('Date invalide');
    $mt=round(array_sum(array_column($lines,'m')),2); if($pay<0||$pay>$mt+0.001) throw new Exception('Le montant payé dépasse le total');
    return Database::tx(function() use($type,$tt,$d,$mode,$pay,$lines,$mt,$p,$opts){
      if($type==='vente'){ $need=[]; foreach($lines as $l) $need[$l['pid']]=($need[$l['pid']]??0)+$l['q'];
        foreach($need as $pid=>$q) if(Stock::level($pid,true)<$q) throw new Exception('Stock insuffisant pour '.Produit::name($pid)); }
      $ch=$p['tiers_id']??'';
      if($ch==='autre'){
        if($mode!=='especes'||$mt-$pay>0.001) throw new Exception('« Autre » paie la totalité, en espèces uniquement');
        $tid=Database::val('SELECT id FROM tiers WHERE occasionnel=1 AND type=?',[$tt]);
        if(!$tid) $tid=Database::run("INSERT INTO tiers(nom,type,categorie,occasionnel) VALUES('Autre',?,?,1)",[$tt,$tt==='client'?'vente_simple':'achat_simple']);
      } else { $tid=Database::val('SELECT id FROM tiers WHERE id=? AND type=? AND occasionnel=0',[(int)$ch,$tt]);
        if(!$tid) throw new Exception('Choisissez un '.$tt.' enregistré ou « Autre »');
        if(empty($opts['solde_cumulatif']) && Database::val('SELECT categorie FROM tiers WHERE id=?',[$tid])!==($tt==='client'?'vente_simple':'achat_simple')) throw new Exception('Ce compte relève d\'une autre catégorie : utilisez son journal (Crédits clients / Comptes fournisseurs)'); }
      $ech=($p['echeance']??'')?:null; if($mt-$pay>0.001&&!$ech&&empty($opts['sans_echeance'])) throw new Exception("Indiquez l'échéance du solde restant");
      $pl=Database::one("SELECT plafond_credit,(SELECT COALESCE(SUM(montant-paye),0) FROM transactions WHERE tiers_id=tiers.id AND statut='valide') e FROM tiers WHERE id=?",[$tid]);
      $enc=!empty($opts['solde_cumulatif'])?Compte::solde($tid):$pl['e'];
      if($pl['plafond_credit']>0 && $enc+$mt-$pay>$pl['plafond_credit']+0.001) throw new Exception('Plafond de crédit dépassé : '.nb($enc).' déjà dû, plafond '.nb($pl['plafond_credit']));
      $id=Database::run('INSERT INTO transactions(type,date,tiers_id,montant,paye,echeance,commande_id,prix_a_confirmer,validation_fin) VALUES(?,?,?,?,?,?,?,?,?)',[$type,$d,$tid,$mt,$pay,$ech,$opts['commande_id']??null,!empty($opts['a_confirmer'])?1:0,isset($opts['validation_fin'])?(int)$opts['validation_fin']:1]);
      foreach($lines as $l){ Database::run('INSERT INTO transaction_lignes(transaction_id,produit_id,qte,prix,montant) VALUES(?,?,?,?,?)',[$id,$l['pid'],$l['q'],$l['pr'],$l['m']]);
        Stock::move($l['pid'],$type==='achat'?$l['q']:-$l['q'],$type,$id,$d); }
      if($pay>0) Database::run('INSERT INTO paiements(transaction_id,date,montant,mode,reference) VALUES(?,?,?,?,?)',[$id,$d,$pay,$mode,trim($p['reference']??'')?:null]);
      Compte::recalcul((int)$tid); return $id; }); }
  static function pay($id,$m,$mode,$ref){
    Database::tx(function() use($id,$m,$mode,$ref){
      $r=Database::one('SELECT montant,paye,statut FROM transactions WHERE id=? FOR UPDATE',[$id]);
      if(!$r||$r['statut']!=='valide') throw new Exception('Opération introuvable ou annulée');
      if($m<=0||$m>$r['montant']-$r['paye']+0.001) throw new Exception('Paiement invalide');
      Database::run('INSERT INTO paiements(transaction_id,date,montant,mode,reference) VALUES(?,CURDATE(),?,?,?)',[$id,$m,mode_ok($mode),$ref?:null]);
      Database::run('UPDATE transactions SET paye=paye+? WHERE id=?',[$m,$id]); Compte::recalcul((int)Database::val('SELECT tiers_id FROM transactions WHERE id=?',[$id])); }); }
  static function cancel($id,$motif,$uid){
    $motif=trim($motif); if($motif==='') throw new Exception("Le motif d'annulation est obligatoire");
    Database::tx(function() use($id,$motif,$uid){
      $t=Database::one('SELECT * FROM transactions WHERE id=? FOR UPDATE',[$id]);
      if(!$t) throw new Exception('Opération introuvable'); if($t['statut']==='annule') throw new Exception('Opération déjà annulée');
      if(strpos((string)$t['libelle'],'Transport ')===0) throw new Exception('Opération issue du module transport : elle ne peut pas être annulée ici');
      $lib=mb_substr('Annulation '.self::numero($t['type'],$t['date'],$id).' : '.$motif,0,190); $today=date('Y-m-d');
      foreach(Database::all('SELECT produit_id,SUM(qte) q FROM transaction_lignes WHERE transaction_id=? GROUP BY produit_id',[$id]) as $l){
        if($t['type']==='achat' && Stock::level($l['produit_id'],true)<$l['q']) throw new Exception('Annulation impossible : stock insuffisant pour '.Produit::name($l['produit_id']).' (déjà vendu ou usiné)');
        Stock::move($l['produit_id'],$t['type']==='achat'?-$l['q']:$l['q'],'annulation',$id,$today,$lib,$uid); }
      foreach(Database::all('SELECT mode,SUM(montant) m FROM paiements WHERE transaction_id=? GROUP BY mode',[$id]) as $p)
        Database::run('INSERT INTO caisse(date,type,montant,motif,user_id,mode) VALUES(?,?,?,?,?,?)',[$today,$t['type']==='vente'?'sortie':'entree',$p['m'],$lib,$uid,$p['mode']]);
      Database::run("UPDATE transactions SET statut='annule',annule_le=NOW(),annule_par=?,annule_motif=? WHERE id=?",[$uid,$motif,$id]); Compte::recalcul((int)$t['tiers_id']); }); }
  static function find($id){
    $t=Database::one('SELECT t.*,x.nom tiers,x.telephone,x.adresse,x.occasionnel FROM transactions t JOIN tiers x ON x.id=t.tiers_id WHERE t.id=?',[$id]); if(!$t) return null;
    $t['numero']=self::numero($t['type'],$t['date'],$t['id']);
    $t['lignes']=Database::all('SELECT l.*,p.nom produit,p.cond_nom,p.cond_qte,u.symbole FROM transaction_lignes l JOIN produits p ON p.id=l.produit_id JOIN unites u ON u.id=p.unite_id WHERE l.transaction_id=? ORDER BY l.id',[$id]);
    $t['paiements']=Database::all('SELECT * FROM paiements WHERE transaction_id=? ORDER BY id',[$id]); return $t; }
  static function receipt($pid){
    $p=Database::one('SELECT * FROM paiements WHERE id=?',[$pid]); if(!$p) return null; $t=self::find($p['transaction_id']);
    $sofar=Database::val('SELECT SUM(montant) FROM paiements WHERE transaction_id=? AND id<=?',[$t['id'],$pid]);
    return ['p'=>$p,'t'=>$t,'reste'=>$t['montant']-$sofar,'numero'=>'R-'.substr($p['date'],0,4).'-'.str_pad($pid,5,'0',STR_PAD_LEFT)]; }
  static function list($type){ return self::withNumero(Database::all('SELECT t.*,x.nom tiers,'.self::RESUME.' resume FROM transactions t JOIN tiers x ON x.id=t.tiers_id WHERE t.type=? ORDER BY t.id DESC LIMIT 50',[$type])); }
  static function due($f){ $w=in_array($f,['client','fournisseur'])?"AND x.type='$f'":'';
    return self::withNumero(Database::all("SELECT t.*,x.nom tiers,x.type tt,x.occasionnel,".self::RESUME." resume FROM transactions t JOIN tiers x ON x.id=t.tiers_id WHERE t.statut='valide' AND t.montant-t.paye>0.001 $w ORDER BY t.echeance IS NULL,t.echeance,t.id")); }
  // Échéances regroupées : une ligne par client / fournisseur (échéance = la plus ancienne), paiement unique réparti sur les opérations les plus anciennes
  static function dueGroups($f){ $g=[]; $today=date('Y-m-d');
    foreach(self::due($f) as $r){ if($r['occasionnel']??0) continue; $k=$r['tiers_id'];
      if(!isset($g[$k])) $g[$k]=['tiers_id'=>$k,'tiers'=>$r['tiers'],'tt'=>$r['tt'],'total'=>0,'n'=>0,'echeance'=>null,'ops'=>[]];
      $re=round($r['montant']-$r['paye'],2); $g[$k]['total']=round($g[$k]['total']+$re,2); $g[$k]['n']++; $g[$k]['ops'][]=$r+['reste'=>$re];
      if($r['echeance']&&($g[$k]['echeance']===null||$r['echeance']<$g[$k]['echeance'])) $g[$k]['echeance']=$r['echeance']; }
    foreach($g as &$x){ $e=$x['echeance']; $x['statut']=!$e?'Sans date':($e<$today?'En retard':($e<=date('Y-m-d',strtotime('+7 days'))?'Cette semaine':'À venir')); } unset($x);
    uasort($g,function($a,$b){ return [$a['echeance']===null,$a['echeance'],$a['tiers']]<=>[$b['echeance']===null,$b['echeance'],$b['tiers']]; }); return array_values($g); }
  static function payGroup($tid,$m,$mode,$ref,$uid){ $m=round($m,2);
    $tot=(float)Database::val("SELECT COALESCE(SUM(montant-paye),0) FROM transactions WHERE tiers_id=? AND statut='valide' AND montant-paye>0.001",[$tid]);
    if($m<=0) throw new Exception('Montant invalide'); if($m>$tot+0.001) throw new Exception('Le montant dépasse le total restant ('.nb($tot).'). Pour une avance, utilisez le journal du compte.');
    Compte::versement($tid,['type'=>'paiement','montant'=>$m,'date'=>date('Y-m-d'),'mode'=>$mode,'reference'=>$ref],$uid); }
}

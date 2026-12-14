<?php
class Paie {   // paiements : écrits dans la caisse de gestion (sortie) ET tracés dans la base employés
  static function payer($eid,$p,$uid){
    $m=round((float)($p['montant']??0),2); $type=in_array($p['type']??'',['salaire','avance','prime'])?$p['type']:'salaire'; $mode=mode_ok($p['mode']??'');
    $date=trim($p['date']??''); $per=trim($p['periode']??''); $ref=trim($p['reference']??'');
    if($m<=0||!strtotime($date)||!preg_match('/^\d{4}-\d{2}$/',$per)) throw new Exception('Montant, date et mois sont obligatoires');
    Tx::both(function() use($eid,$m,$type,$mode,$date,$per,$ref,$uid){
      $e=Employes::one('SELECT nom,actif FROM employes WHERE id=? FOR UPDATE',[$eid]); if(!$e) throw new Exception('Employé introuvable'); if(!$e['actif']) throw new Exception('Employé inactif');
      $cp=$mode==='especes'?'especes':'virtuelle';
      if($m>Caisse::solde($cp)+0.001) throw new Exception('Solde insuffisant en caisse '.($cp==='especes'?'espèces':'virtuelle').' : '.nb(Caisse::solde($cp)));
      $cid=Database::run('INSERT INTO caisse(date,type,montant,motif,user_id,mode) VALUES(?,?,?,?,?,?)',[$date,'sortie',$m,mb_substr(ucfirst($type).' '.$per.' — '.$e['nom'],0,190),$uid,$mode]);
      Employes::run('INSERT INTO paies(employe_id,date,periode,type,montant,mode,reference,caisse_id,user_id) VALUES(?,?,?,?,?,?,?,?,?)',[$eid,$date,$per,$type,$m,$mode,$ref?:null,$cid,$uid]); }); }
  static function annuler($pid,$motif,$uid){ $motif=trim($motif); if($motif==='') throw new Exception("Le motif d'annulation est obligatoire");
    Tx::both(function() use($pid,$motif,$uid){
      $p=Employes::one('SELECT p.*,e.nom FROM paies p JOIN employes e ON e.id=p.employe_id WHERE p.id=? FOR UPDATE',[$pid]);
      if(!$p) throw new Exception('Paiement introuvable'); if($p['statut']==='annule') throw new Exception('Paiement déjà annulé');
      Database::run("INSERT INTO caisse(date,type,montant,motif,user_id,mode) VALUES(CURDATE(),'entree',?,?,?,?)",[$p['montant'],mb_substr("Annulation paie n° $pid — ".$p['nom'].' : '.$motif,0,190),$uid,$p['mode']]);
      Employes::run("UPDATE paies SET statut='annule',annule_le=NOW(),annule_par=?,annule_motif=? WHERE id=?",[$uid,$motif,$pid]); }); }
  static function historique($eid){ return Employes::all('SELECT * FROM paies WHERE employe_id=? ORDER BY date DESC,id DESC LIMIT 100',[$eid]); }
  static function resume($eid,$mois){ return Employes::one("SELECT COALESCE(SUM(CASE WHEN type IN ('salaire','avance') THEN montant END),0) verse,COALESCE(SUM(CASE WHEN type='prime' THEN montant END),0) primes FROM paies WHERE employe_id=? AND periode=? AND statut='valide'",[$eid,$mois]); }
  static function mois($mois){ return Employes::all("SELECT e.id,e.nom,e.poste,e.salaire_base,e.photo,COALESCE(SUM(CASE WHEN p.type IN ('salaire','avance') THEN p.montant END),0) verse,COALESCE(SUM(CASE WHEN p.type='prime' THEN p.montant END),0) primes FROM employes e LEFT JOIN paies p ON p.employe_id=e.id AND p.periode=? AND p.statut='valide' WHERE e.actif=1 GROUP BY e.id,e.nom,e.poste,e.salaire_base,e.photo ORDER BY e.nom",[$mois]); }
}

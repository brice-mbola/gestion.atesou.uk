<?php
class Usinage {
  static function create($p){
    $d=$p['date']??''; $pa=(float)$p['paddy']; $ri=(float)$p['riz']; $so=(float)$p['son']; $br=(float)$p['brisures']; $de=(float)$p['dechets'];
    if($pa<=0||min($ri,$so,$br,$de)<0||!strtotime($d)) throw new Exception('Champs invalides');
    if(abs($ri+$so+$br+$de-$pa)>0.5) throw new Exception('Le total des produits doit être égal au paddy utilisé');
    Database::tx(function() use($d,$pa,$ri,$so,$br,$de){
      $idP=Produit::idByName('Paddy'); if(Stock::level($idP,true)<$pa) throw new Exception('Stock de paddy insuffisant');
      $id=Database::run('INSERT INTO usinages(date,paddy,riz,son,brisures,dechets,rendement) VALUES(?,?,?,?,?,?,?)',[$d,$pa,$ri,$so,$br,$de,round($ri/$pa*100,2)]);
      Stock::move($idP,-$pa,'usinage',$id,$d);
      foreach(['Riz blanc'=>$ri,'Son'=>$so,'Brisures'=>$br] as $n=>$q) if($q>0) Stock::move(Produit::idByName($n),$q,'usinage',$id,$d); }); }
  static function report($per){ $fmt=['jour'=>'%Y-%m-%d','mois'=>'%Y-%m','annee'=>'%Y'][$per]??'%Y-%m-%d';
    return Database::all("SELECT DATE_FORMAT(date,'$fmt') p,SUM(paddy) pa,SUM(riz) ri,SUM(son) so,SUM(brisures) br,SUM(dechets) de,ROUND(SUM(riz)/SUM(paddy)*100,1) r FROM usinages WHERE statut='valide' GROUP BY p ORDER BY p DESC LIMIT 30"); }
  static function cancel($id,$motif,$uid){
    $motif=trim($motif); if($motif==='') throw new Exception("Le motif d'annulation est obligatoire");
    Database::tx(function() use($id,$motif,$uid){
      $u=Database::one('SELECT * FROM usinages WHERE id=? FOR UPDATE',[$id]);
      if(!$u) throw new Exception('Usinage introuvable'); if($u['statut']==='annule') throw new Exception('Usinage déjà annulé');
      $lib=mb_substr('Annulation usinage n° '.$id.' : '.$motif,0,190); $today=date('Y-m-d'); $out=['Riz blanc'=>$u['riz'],'Son'=>$u['son'],'Brisures'=>$u['brisures']];
      foreach($out as $n=>$q){ $pid=Produit::idByName($n); if($q>0&&Stock::level($pid,true)<$q) throw new Exception("Annulation impossible : stock de $n insuffisant (déjà vendu ?)"); }
      foreach($out as $n=>$q) if($q>0) Stock::move(Produit::idByName($n),-$q,'annulation',$id,$today,$lib,$uid);
      Stock::move(Produit::idByName('Paddy'),$u['paddy'],'annulation',$id,$today,$lib,$uid);
      Database::run("UPDATE usinages SET statut='annule',annule_le=NOW(),annule_par=?,annule_motif=? WHERE id=?",[$uid,$motif,$id]); }); }
  static function history(){ return Database::all('SELECT * FROM usinages ORDER BY id DESC LIMIT 50'); }
}

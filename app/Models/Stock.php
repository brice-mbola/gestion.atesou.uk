<?php
class Stock {
  static function level($pid,$lock=false){
    if($lock) Database::val('SELECT id FROM produits WHERE id=? FOR UPDATE',[$pid]);
    return (float)Database::val('SELECT COALESCE(SUM(qte),0) FROM mouvements WHERE produit_id=?',[$pid]); }
  static function move($pid,$qte,$src,$ref,$date,$motif=null,$uid=null){
    Database::run('INSERT INTO mouvements(produit_id,qte,source,ref_id,date,motif,user_id) VALUES(?,?,?,?,?,?,?)',[$pid,$qte,$src,$ref,$date,$motif,$uid]); }
  static function levels(){ return Database::all('SELECT p.id,p.nom,p.prix_achat,p.cond_nom,p.cond_qte,u.symbole,COALESCE(SUM(m.qte),0) q FROM produits p JOIN unites u ON u.id=p.unite_id LEFT JOIN mouvements m ON m.produit_id=p.id GROUP BY p.id,p.nom,p.prix_achat,p.cond_nom,p.cond_qte,u.symbole ORDER BY p.categorie DESC,p.nom'); }
  static function register($a,$b,$pid){
    return Database::all('SELECT m.*,p.nom produit,p.cond_nom,p.cond_qte,u.symbole FROM mouvements m JOIN produits p ON p.id=m.produit_id JOIN unites u ON u.id=p.unite_id WHERE m.date BETWEEN ? AND ?'.($pid?' AND m.produit_id=?':'').' ORDER BY m.date DESC,m.id DESC', $pid?[$a,$b,$pid]:[$a,$b]); }
  static function adjust($pid,$sens,$q,$motif,$date,$uid){
    if($q<=0||$motif===''||!strtotime($date)) throw new Exception('Quantité, motif et date sont obligatoires');
    Database::tx(function() use($pid,$sens,$q,$motif,$date,$uid){
      if($sens<0 && self::level($pid,true)<$q) throw new Exception('Stock insuffisant pour ce retrait');
      self::move($pid,$sens*$q,'ajustement',0,$date,$motif,$uid); }); }
}

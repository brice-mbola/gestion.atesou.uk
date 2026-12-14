<?php
class Produit {
  static function all(){ return Database::all('SELECT p.*,u.symbole FROM produits p JOIN unites u ON u.id=p.unite_id ORDER BY p.categorie DESC,p.nom'); }
  static function units(){ return Database::all('SELECT * FROM unites ORDER BY nom'); }
  static function name($id){ return Database::val('SELECT nom FROM produits WHERE id=?',[$id]); }
  static function idByName($n){ return (int)Database::val('SELECT id FROM produits WHERE nom=?',[$n]); }
  static function handle($p){
    if(isset($p['u_nom'])){ $n=trim($p['u_nom']); $s=trim($p['u_sym']); if($n===''||$s==='') throw new Exception('Nom et symbole obligatoires'); Database::run('INSERT INTO unites(nom,symbole) VALUES(?,?)',[$n,$s]); }
    elseif(isset($p['p_nom'])){ $n=trim($p['p_nom']); if($n==='') throw new Exception('Nom obligatoire'); Database::run("INSERT INTO produits(nom,categorie,unite_id) VALUES(?,'ppn',?)",[$n,(int)$p['p_unite']]); }
    else foreach(($p['pa']??[]) as $id=>$pa){
      $cq=(float)($p['cq'][$id]??0); $cn=trim($p['cn'][$id]??''); if($cq<=0||$cn===''){ $cq=null; $cn=null; }
      Database::run('UPDATE produits SET prix_achat=?,prix_vente=?,cond_nom=?,cond_qte=? WHERE id=?',[(float)$pa,(float)$p['pv'][$id],$cn,$cq,(int)$id]);
      if(!empty($p['un'][$id])) Database::run("UPDATE produits SET unite_id=? WHERE id=? AND categorie='ppn'",[(int)$p['un'][$id],(int)$id]); } }
}

<?php
class Caisse {
  static function solde($compte='especes'){ $e=$compte==='especes'; $c=$e?"mode='especes'":"mode<>'especes'"; $p=$e?"p.mode='especes'":"p.mode<>'especes'";
    return (float)Database::val("SELECT (SELECT COALESCE(SUM(IF(type='entree',montant,-montant)),0) FROM caisse WHERE $c)+(SELECT COALESCE(SUM(IF(t.type='vente',p.montant,-p.montant)),0) FROM paiements p JOIN transactions t ON t.id=p.transaction_id WHERE $p)"); }
  static function add($sens,$m,$motif,$date,$mode,$uid){
    $m=round($m,2); $mode=mode_ok($mode); $cp=$mode==='especes'?'especes':'virtuelle';
    if($m<=0||$motif===''||!strtotime($date)) throw new Exception('Montant, motif et date sont obligatoires');
    Database::tx(function() use($sens,$m,$motif,$date,$mode,$uid,$cp){
      if($sens==='sortie' && $m>self::solde($cp)+0.001) throw new Exception('Solde insuffisant en caisse '.($cp==='especes'?'espèces':'virtuelle').' : '.nb(self::solde($cp)));
      Database::run('INSERT INTO caisse(date,type,montant,motif,user_id,mode) VALUES(?,?,?,?,?,?)',[$date,$sens,$m,$motif,$uid,$mode]); }); }
  static function journal($a,$b,$c){
    $cc=$c==='especes'?"AND c.mode='especes'":($c==='virtuelle'?"AND c.mode<>'especes'":''); $cp=str_replace('c.','p.',$cc);
    return Database::all("SELECT date,sens,montant,motif,src,mode FROM (
      SELECT c.date,c.type sens,c.montant,c.motif,'Saisie' src,c.mode,c.id o FROM caisse c WHERE c.date BETWEEN ? AND ? $cc
      UNION ALL
      SELECT p.date,IF(t.type='vente','entree','sortie'),p.montant,CONCAT(IF(t.type='vente','Encaissement vente · ','Paiement achat · '),x.nom),'Auto',p.mode,p.id+1000000 FROM paiements p JOIN transactions t ON t.id=p.transaction_id JOIN tiers x ON x.id=t.tiers_id WHERE p.date BETWEEN ? AND ? $cp
    ) j ORDER BY date DESC,o DESC",[$a,$b,$a,$b]); }
}

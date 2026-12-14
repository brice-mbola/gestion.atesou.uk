<?php
class Tiers {
  static function all($type=''){ $w=in_array($type,['client','fournisseur'])?"WHERE x.type='$type'":'';
    return Database::all("SELECT x.*,COALESCE(SUM(t.montant-t.paye),0) solde FROM tiers x LEFT JOIN transactions t ON t.tiers_id=x.id AND t.statut='valide' $w GROUP BY x.id ORDER BY x.type,x.nom"); }
  static function registered($tt){ return Database::all('SELECT id,nom FROM tiers WHERE type=? AND occasionnel=0 ORDER BY nom',[$tt]); }
  static function find($id){ return Database::one('SELECT * FROM tiers WHERE id=?',[$id]); }
  static function history($id){ return Transaction::withNumero(Database::all('SELECT t.*,'.Transaction::RESUME.' resume FROM transactions t WHERE t.tiers_id=? ORDER BY t.date DESC,t.id DESC',[$id])); }
  static function save($p,$file=null){
    $nom=trim($p['nom']??''); if($nom==='') throw new Exception('Le nom est obligatoire');
    $type=(($p['type']??'')==='fournisseur')?'fournisseur':'client'; $tel=trim($p['telephone']??'')?:null; $adr=trim($p['adresse']??'')?:null; $pl=max(0,(float)($p['plafond']??0));
    if(!empty($p['id'])){ $cur=self::find((int)$p['id']); if(!$cur) throw new Exception('Fiche introuvable');
      if($cur['occasionnel']) throw new Exception('« Autre » est un compte système : modification impossible');
      $nt=isset($p['type'])?$type:$cur['type'];
      if($nt!==$cur['type'] && Database::val('SELECT COUNT(*) FROM transactions WHERE tiers_id=?',[$cur['id']])) throw new Exception('Le type ne peut plus changer : des opérations sont enregistrées');
      Database::run('UPDATE tiers SET nom=?,type=?,telephone=?,adresse=?,plafond_credit=? WHERE id=?',[$nom,$nt,$tel,$adr,$pl,$cur['id']]);
      $ph=Upload::image($file,ROOT.'/uploads/tiers'); if($ph){ Database::run('UPDATE tiers SET photo=? WHERE id=?',[$ph,$cur['id']]); Upload::remove(ROOT.'/uploads/tiers',$cur['photo']); } }
    else { $ph=Upload::image($file,ROOT.'/uploads/tiers'); $si=max(0,round((float)($p['solde_initial']??0),2)); $ech=($p['echeance']??'')?:null;
      try{ Database::tx(function() use($nom,$type,$tel,$adr,$pl,$ph,$si,$ech){
          $id=Database::run('INSERT INTO tiers(nom,type,telephone,adresse,plafond_credit,photo) VALUES(?,?,?,?,?,?)',[$nom,$type,$tel,$adr,$pl,$ph]);
          if($si>0) Database::run("INSERT INTO transactions(type,date,tiers_id,montant,paye,echeance,libelle) VALUES(?,CURDATE(),?,?,0,?,'Solde initial')",[$type==='fournisseur'?'achat':'vente',$id,$si,$ech]); });
      }catch(Throwable $e){ Upload::remove(ROOT.'/uploads/tiers',$ph); throw $e; } } }
  static function delete($id){ $t=self::find($id); if(!$t) throw new Exception('Fiche introuvable');
    if($t['occasionnel']) throw new Exception('« Autre » est un compte système : suppression impossible');
    $n=(int)Database::val('SELECT COUNT(*) FROM transactions WHERE tiers_id=?',[$id]);
    if($n>0) throw new Exception("Suppression impossible : $n opération(s) enregistrée(s) (historique à conserver). Modifiez la fiche à la place.");
    Database::run('DELETE FROM tiers WHERE id=?',[$id]); Upload::remove(ROOT.'/uploads/tiers',$t['photo']); }
}

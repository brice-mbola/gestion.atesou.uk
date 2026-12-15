<?php
class Tiers {
  const CATS=['client'=>['vente_simple'=>'Vente simple','transport'=>'Transport','riz_blanc'=>'Vente de riz blanc'],'fournisseur'=>['achat_simple'=>'Achat simple','paddy'=>'Achat de paddy']];
  static function catLabel($c){ foreach(self::CATS as $l) if(isset($l[$c])) return $l[$c]; return ''; }
  static function all($type=''){ $w=in_array($type,['client','fournisseur'])?"WHERE x.type='$type'":'';
    return Database::all("SELECT x.*,COALESCE(SUM(t.montant-t.paye),0) solde FROM tiers x LEFT JOIN transactions t ON t.tiers_id=x.id AND t.statut='valide' $w GROUP BY x.id ORDER BY x.type,x.nom"); }
  static function listeComptes($type='',$cat='',$q=''){ $w=''; $pr=[];
    if(in_array($type,['client','fournisseur'])){ $w.=' AND x.type=?'; $pr[]=$type; }
    if($cat!==''){ $w.=' AND x.categorie=?'; $pr[]=$cat; }
    if($q!==''){ $w.=' AND (x.nom LIKE ? OR x.telephone LIKE ?)'; $pr[]="%$q%"; $pr[]="%$q%"; }
    $rows=Database::all("SELECT x.*,
      COALESCE((SELECT SUM(t.montant) FROM transactions t WHERE t.tiers_id=x.id AND t.statut='valide'),0)
      -COALESCE((SELECT SUM(p.montant) FROM paiements p JOIN transactions t ON t.id=p.transaction_id WHERE t.tiers_id=x.id AND t.statut='valide'),0)
      -COALESCE((SELECT SUM(CASE WHEN v.type='remboursement' THEN -v.montant ELSE v.montant END) FROM versements v WHERE v.tiers_id=x.id AND v.statut='valide'),0) solde
      FROM tiers x WHERE 1=1$w ORDER BY x.type,x.nom",$pr);
    foreach($rows as &$r){ $r['solde']=round($r['solde'],2); $r['etat']=$r['occasionnel']?'Comptant':Compte::etat($r['solde'],$r['type']); } return $rows; }
  static function totalSoldes($type){ $s=0; foreach(self::listeComptes($type) as $r) if(!$r['occasionnel']) $s+=$r['solde']; return round($s,2); }   // somme algébrique des soldes
  static function suivi($t){ return in_array($t['categorie'],['riz_blanc','paddy']); }   // journal (riz blanc, paddy) ou détail (les autres)
  // Le type (client/fournisseur) ne peut changer que si la fiche n'a, au plus, qu'un solde initial
  static function typeModifiable($id){
    $ntx=(int)Database::val("SELECT COUNT(*) FROM transactions WHERE tiers_id=? AND statut='valide'",[$id]);
    $nv=(int)Database::val("SELECT COUNT(*) FROM versements WHERE tiers_id=? AND statut='valide'",[$id]); $nc=(int)Database::val('SELECT COUNT(*) FROM commandes WHERE tiers_id=?',[$id]);
    if($nv||$nc||$ntx>1) return false;
    if($ntx===1){ $t=Database::one("SELECT id,libelle FROM transactions WHERE tiers_id=? AND statut='valide'",[$id]);
      if($t['libelle']!=='Solde initial'||Database::val('SELECT COUNT(*) FROM transaction_lignes WHERE transaction_id=?',[$t['id']])||Database::val('SELECT COUNT(*) FROM paiements WHERE transaction_id=?',[$t['id']])) return false; }
    return true; }
  static function convertir($cur,$nt,$cat){
    if(!self::typeModifiable($cur['id'])) throw new Exception('Le type est fixé : cette fiche a plus d\'une opération enregistrée');
    $uid=Auth::user()['id']; $de=$cur['type']==='client'?'client':'fournisseur';
    Database::tx(function() use($cur,$nt,$cat,$uid,$de){
      $t=Database::one("SELECT id,montant,date FROM transactions WHERE tiers_id=? AND statut='valide' FOR UPDATE",[$cur['id']]);
      if($t) Transaction::cancel((int)$t['id'],'Erreur de type : converti en '.$nt,$uid);
      Database::run('UPDATE tiers SET type=?,categorie=? WHERE id=?',[$nt,$cat,$cur['id']]);
      // un solde dû par un client équivaut à une avance versée à un fournisseur (et inversement) : crédit sans mouvement de caisse
      if($t) Database::run("INSERT INTO versements(tiers_id,date,type,montant,motif,user_id) VALUES(?,?,'correction',?,?,?)",[$cur['id'],$t['date'],$t['montant'],mb_substr('Solde initial (converti de '.$de.' en '.$nt.')',0,190),$uid]);
      Compte::recalcul((int)$cur['id']); }); }
  static function registered($tt,$cat=null){ return $cat?Database::all('SELECT id,nom FROM tiers WHERE type=? AND categorie=? AND occasionnel=0 ORDER BY nom',[$tt,$cat]):Database::all('SELECT id,nom FROM tiers WHERE type=? AND occasionnel=0 ORDER BY nom',[$tt]); }
  static function find($id){ return Database::one('SELECT * FROM tiers WHERE id=?',[$id]); }
  static function history($id){ return Transaction::withNumero(Database::all('SELECT t.*,'.Transaction::RESUME.' resume FROM transactions t WHERE t.tiers_id=? ORDER BY t.date DESC,t.id DESC',[$id])); }
  static function save($p,$file=null){
    $nom=trim($p['nom']??''); if($nom==='') throw new Exception('Le nom est obligatoire');
    $type=(($p['type']??'')==='fournisseur')?'fournisseur':'client'; $tel=trim($p['telephone']??'')?:null; $adr=trim($p['adresse']??'')?:null; $pl=max(0,(float)($p['plafond']??0)); $cat=trim($p['categorie']??'');
    if(!isset(self::CATS[$type][$cat])) throw new Exception('Choisissez la catégorie : '.implode(', ',self::CATS[$type]));
    if(!empty($p['id'])){ $cur=self::find((int)$p['id']); if(!$cur) throw new Exception('Fiche introuvable');
      if($cur['occasionnel']) throw new Exception('« Autre » est un compte système : modification impossible');
      $nt=isset($p['type'])?$type:$cur['type'];
      if($nt!==$cur['type']) self::convertir($cur,$nt,$cat);
      Database::run('UPDATE tiers SET nom=?,type=?,categorie=?,telephone=?,adresse=?,plafond_credit=? WHERE id=?',[$nom,$nt,$cat,$tel,$adr,$pl,$cur['id']]);
      $ph=Upload::image($file,ROOT.'/uploads/tiers'); if($ph){ Database::run('UPDATE tiers SET photo=? WHERE id=?',[$ph,$cur['id']]); Upload::remove(ROOT.'/uploads/tiers',$cur['photo']); } }
    else { $ph=Upload::image($file,ROOT.'/uploads/tiers'); $si=round((float)($p['solde_initial']??0),2); $ech=($p['echeance']??'')?:null;
      try{ Database::tx(function() use($nom,$type,$cat,$tel,$adr,$pl,$ph,$si,$ech){
          $id=Database::run('INSERT INTO tiers(nom,type,categorie,telephone,adresse,plafond_credit,photo) VALUES(?,?,?,?,?,?,?)',[$nom,$type,$cat,$tel,$adr,$pl,$ph]);
          if($si>0) Database::run("INSERT INTO transactions(type,date,tiers_id,montant,paye,echeance,libelle) VALUES(?,CURDATE(),?,?,0,?,'Solde initial')",[$type==='fournisseur'?'achat':'vente',$id,$si,$ech]);
          elseif($si<0) Database::run("INSERT INTO versements(tiers_id,date,type,montant,motif,user_id) VALUES(?,CURDATE(),'correction',?,'Solde initial (crédit)',?)",[$id,-$si,Auth::user()['id']]); });
      }catch(Throwable $e){ Upload::remove(ROOT.'/uploads/tiers',$ph); throw $e; } }
    return (int)Database::val('SELECT id FROM tiers WHERE nom=? AND type=?',[$nom,$type]); }
  static function delete($id){ $t=self::find($id); if(!$t) throw new Exception('Fiche introuvable');
    if($t['occasionnel']) throw new Exception('« Autre » est un compte système : suppression impossible');
    $n=(int)Database::val('SELECT COUNT(*) FROM transactions WHERE tiers_id=?',[$id]);
    if($n>0) throw new Exception("Suppression impossible : $n opération(s) enregistrée(s) (historique à conserver). Modifiez la fiche à la place.");
    Database::run('DELETE FROM tiers WHERE id=?',[$id]); Upload::remove(ROOT.'/uploads/tiers',$t['photo']); }
}

<?php
class Employe {   // données des employés : base "employes" (séparée de gestion)
  static function all(){ return Employes::all('SELECT * FROM employes ORDER BY actif DESC,nom'); }
  static function find($id){ return Employes::one('SELECT * FROM employes WHERE id=?',[$id]); }
  static function toggle($id){ Employes::run('UPDATE employes SET actif=1-actif WHERE id=?',[$id]); }
  static function save($p,$file=null){
    $nom=trim($p['nom']??''); if($nom==='') throw new Exception('Le nom est obligatoire');
    $tel=trim($p['telephone']??'')?:null; $adr=trim($p['adresse']??'')?:null; $poste=trim($p['poste']??'')?:null; $d=($p['date_embauche']??'')?:null;
    $s=max(0,round((float)($p['salaire_base']??0),2)); $id=(int)($p['id']??0);
    if($d&&!strtotime($d)) throw new Exception("Date d'embauche invalide");
    $ph=Upload::image($file,ROOT.'/uploads/employes');
    try{
      if($id){ $cur=self::find($id); if(!$cur) throw new Exception('Fiche introuvable');
        Employes::run('UPDATE employes SET nom=?,telephone=?,adresse=?,poste=?,date_embauche=?,salaire_base=? WHERE id=?',[$nom,$tel,$adr,$poste,$d,$s,$id]);
        if($ph){ Employes::run('UPDATE employes SET photo=? WHERE id=?',[$ph,$id]); Upload::remove(ROOT.'/uploads/employes',$cur['photo']); }
      } else Employes::run('INSERT INTO employes(nom,telephone,adresse,poste,date_embauche,salaire_base,photo) VALUES(?,?,?,?,?,?,?)',[$nom,$tel,$adr,$poste,$d,$s,$ph]);
    }catch(Throwable $e){ Upload::remove(ROOT.'/uploads/employes',$ph); throw $e; } }
  static function delete($id){ $e=self::find($id); if(!$e) throw new Exception('Fiche introuvable');
    $n=(int)Employes::val('SELECT COUNT(*) FROM paies WHERE employe_id=?',[$id]);
    if($n>0) throw new Exception("Suppression impossible : $n paiement(s) enregistré(s). Désactivez l'employé à la place.");
    Employes::run('DELETE FROM employes WHERE id=?',[$id]); Upload::remove(ROOT.'/uploads/employes',$e['photo']); }
}

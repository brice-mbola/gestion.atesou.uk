<?php
class User {
  static function count(){ return (int)Database::val('SELECT COUNT(*) FROM users'); }
  static function all(){ return Database::all('SELECT * FROM users ORDER BY login'); }
  static function roles(){ return ['admin'=>'Administrateur','comptable'=>'Comptable','stockage'=>'Stockage','convoyeur'=>'Convoyeur','chauffeur'=>'Chauffeur']; }
  static function employes(){ try{ return Employes::all('SELECT id,nom FROM employes WHERE actif=1 ORDER BY nom'); }catch(Throwable $e){ return []; } }
  static function employeId($v){ $v=(int)$v; if($v<=0) return null; if(!Employes::val('SELECT id FROM employes WHERE id=?',[$v])) throw new Exception('Employé introuvable'); return $v; }
  static function setEmploye($id,$emp){ $e=self::employeId($emp);
    if($e && Database::val('SELECT id FROM users WHERE employe_id=? AND id<>?',[$e,$id])) throw new Exception('Cet employé est déjà lié à un autre compte');
    Database::run('UPDATE users SET employe_id=? WHERE id=?',[$e,$id]); }
  static function email($e){ $e=trim((string)$e); if($e==='') return null; if(strlen($e)>160||!filter_var($e,FILTER_VALIDATE_EMAIL)) throw new Exception('Adresse e-mail invalide'); return $e; }
  static function create($login,$nom,$mdp,$role,$email='',$emp=0){
    if($login===''||$nom===''||strlen($mdp)<8||!isset(self::roles()[$role])) throw new Exception('Champs invalides (mot de passe : 8 caractères minimum)');
    $e=self::email($email); $ei=self::employeId($emp);
    if($ei && Database::val('SELECT id FROM users WHERE employe_id=?',[$ei])) throw new Exception('Cet employé est déjà lié à un autre compte');
    Database::run('INSERT INTO users(login,nom,mdp,role,email,employe_id) VALUES(?,?,?,?,?,?)',[$login,$nom,password_hash($mdp,PASSWORD_DEFAULT),$role,$e,$ei]); }
  static function setEmail($id,$email){ Database::run('UPDATE users SET email=? WHERE id=?',[self::email($email),$id]); }
  static function toggle($id,$self){ if($id===$self) throw new Exception('Vous ne pouvez pas désactiver votre propre compte'); Database::run('UPDATE users SET actif=1-actif WHERE id=?',[$id]); }
  static function reset($id,$mdp){ if(strlen($mdp)<8) throw new Exception('Mot de passe : 8 caractères minimum'); Database::run('UPDATE users SET mdp=? WHERE id=?',[password_hash($mdp,PASSWORD_DEFAULT),$id]); }
}

<?php
class User {
  static function count(){ return (int)Database::val('SELECT COUNT(*) FROM users'); }
  static function all(){ return Database::all('SELECT * FROM users ORDER BY login'); }
  static function roles(){ return ['admin'=>'Administrateur','comptable'=>'Comptable','stockage'=>'Stockage','convoyeur'=>'Convoyeur']; }
  static function email($e){ $e=trim((string)$e); if($e==='') return null; if(strlen($e)>160||!filter_var($e,FILTER_VALIDATE_EMAIL)) throw new Exception('Adresse e-mail invalide'); return $e; }
  static function create($login,$nom,$mdp,$role,$email=''){
    if($login===''||$nom===''||strlen($mdp)<8||!isset(self::roles()[$role])) throw new Exception('Champs invalides (mot de passe : 8 caractères minimum)');
    $e=self::email($email); Database::run('INSERT INTO users(login,nom,mdp,role,email) VALUES(?,?,?,?,?)',[$login,$nom,password_hash($mdp,PASSWORD_DEFAULT),$role,$e]); }
  static function setEmail($id,$email){ Database::run('UPDATE users SET email=? WHERE id=?',[self::email($email),$id]); }
  static function toggle($id,$self){ if($id===$self) throw new Exception('Vous ne pouvez pas désactiver votre propre compte'); Database::run('UPDATE users SET actif=1-actif WHERE id=?',[$id]); }
  static function reset($id,$mdp){ if(strlen($mdp)<8) throw new Exception('Mot de passe : 8 caractères minimum'); Database::run('UPDATE users SET mdp=? WHERE id=?',[password_hash($mdp,PASSWORD_DEFAULT),$id]); }
}

<?php
class Auth {
  static function user(){ return $_SESSION['u']??null; }
  static function can($roles){ $u=self::user(); return $u && ($u['role']==='admin' || in_array($u['role'],$roles)); }
  static function attempt($login,$pass){
    $u=Database::one('SELECT * FROM users WHERE login=? AND actif=1',[$login]);
    if($u && password_verify($pass,$u['mdp'])){ session_regenerate_id(true); $_SESSION['u']=['id'=>(int)$u['id'],'nom'=>$u['nom'],'role'=>$u['role']]; return true; }
    usleep(600000); return false; }
  static function logout(){ $_SESSION=[]; session_destroy(); }
  static function menu(){ $m=[]; if(!self::user()) return $m; $m['dashboard/index']='Tableau de bord';
    if(self::can(['comptable'])){ $m['transaction/achat']='Achats'; $m['transaction/vente']='Ventes'; $m['caisse/index']='Caisse'; $m['echeance/index']='Échéances'; $m['tiers/index']='Clients / Fournisseurs'; $m['produit/index']='Produits'; $m['compte/clients']='Crédits clients'; $m['compte/fournisseurs']='Comptes fournisseurs'; $m['employe/index']='Employés'; }
    if(self::can(['stockage'])) $m['usinage/index']='Décorticage';
    if(self::can(['stockage','comptable'])) $m['stock/index']='Stock';
    if(self::can([])) $m['user/index']='Utilisateurs'; return $m; }
}

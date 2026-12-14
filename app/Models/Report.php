<?php
class Report {
  static function kpis($fin){
    $v=function($s){ return Database::val($s)?:0; };
    $u=Database::one('SELECT COALESCE(SUM(paddy),0) p,COALESCE(SUM(riz),0) r,COALESCE(SUM(son),0) s,COALESCE(SUM(brisures),0) b FROM usinages WHERE statut=\'valide\' AND date=CURDATE()');
    $prod=['Paddy usiné (jour, kg)'=>nb($u['p']),'Riz blanc produit (kg)'=>nb($u['r']),'Son / Brisures (kg)'=>nb($u['s']).' / '.nb($u['b']),'Rendement moyen'=>$v('SELECT ROUND(SUM(riz)/SUM(paddy)*100,1) FROM usinages WHERE statut=\'valide\'').' %'];
    if(!$fin) return $prod;
    $valeur=0; foreach(Stock::levels() as $s) $valeur+=$s['q']*$s['prix_achat'];
    $enc=function($t) use($v){ return nb($v("SELECT SUM(p.montant) FROM paiements p JOIN transactions t ON t.id=p.transaction_id WHERE t.type='$t' AND t.statut='valide' AND p.date=CURDATE()")); };
    return ['Valeur des stocks'=>nb($valeur),
      'Achats du jour'=>nb($v("SELECT SUM(montant) FROM transactions WHERE type='achat' AND statut='valide' AND (libelle IS NULL OR libelle<>'Solde initial') AND date=CURDATE()")),
      'Ventes du jour'=>nb($v("SELECT SUM(montant) FROM transactions WHERE type='vente' AND statut='valide' AND (libelle IS NULL OR libelle<>'Solde initial') AND date=CURDATE()")),
      'Recettes du jour (encaissé)'=>$enc('vente'),'Dépenses du jour (décaissé)'=>$enc('achat'),
      'Caisse espèces'=>nb(Caisse::solde('especes')),'Caisse virtuelle'=>nb(Caisse::solde('virtuelle')),
      'Crédits clients'=>nb($v("SELECT SUM(montant-paye) FROM transactions WHERE type='vente' AND statut='valide'")),
      'Dettes fournisseurs'=>nb($v("SELECT SUM(montant-paye) FROM transactions WHERE type='achat' AND statut='valide'")),
      'Crédits en retard'=>nb($v("SELECT SUM(montant-paye) FROM transactions WHERE statut='valide' AND montant-paye>0.001 AND echeance<CURDATE()"))]+$prod; }
}

<?php
function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function nb($n){ return number_format((float)$n, 2, ',', ' '); }
function u($r,$q=[]){ return 'index.php?r='.$r.($q?'&'.http_build_query($q):''); }
function modes(){ return ['especes'=>'Espèces','mobile_money'=>'Mobile money','virement'=>'Virement','cheque'=>'Chèque']; }
function mode_ok($m){ return isset(modes()[$m])?$m:'especes'; }
function mode_options($sel=''){ foreach(modes() as $k=>$l) echo '<option value="'.$k.'"'.($k===$sel?' selected':'').'>'.h($l).'</option>'; }
function pay_form($id,$reste){
  echo '<form method="post" style="margin:0"><input type="hidden" name="id" value="'.(int)$id.'"><input type="number" step="0.01" name="montant" max="'.$reste.'" style="width:90px" required><select name="mode">'; mode_options();
  echo '</select><input name="reference" placeholder="Réf." style="width:70px"><button name="pay" value="1">Payer</button></form>'; }
function cfg($k,$d=''){ static $c; $c ??= require ROOT.'/app/config.php'; return $c[$k]??$d; }
function qte_fmt($q,$sym,$cn=null,$cq=null){   // quantité en unité de base (kg) ; conditionnement indiqué entre parenthèses, sans décimales
  $f=function($x){ return rtrim(rtrim(number_format((float)$x,2,',',' '),'0'),','); }; $s=$f($q).' '.$sym;
  if($cn&&$cq>0&&$q>=$cq-0.00001){ $n=(int)floor($q/$cq+1e-9); $r=round($q-$n*$cq,2); $s.=' ('.$n.' '.($n>1?$cn.'s':$cn).($r>0.001?' + '.$f($r).' '.$sym:'').')'; }
  return $s; }
function sg($n,$ar=false){ $n=round((float)$n,2); $c=$n>0.005?'pos':($n<-0.005?'neg':'zero'); return '<span class="sd '.$c.'">'.($ar?number_format($n,0,',',' ').' Ar':nb($n)).'</span>'; }   // solde signé, négatif affiché avec son signe et sa couleur
function ar($n){ return number_format((float)$n,0,',',' ').' Ar'; }
function num($x){ return rtrim(rtrim(number_format((float)$x,2,',',' '),'0'),','); }

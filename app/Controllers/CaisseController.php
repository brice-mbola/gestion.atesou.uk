<?php
class CaisseController extends Controller {
  function index(){ $err='';
    if($this->isPost()){ try{
        Caisse::add(isset($_POST['retrait'])?'sortie':'entree',(float)$_POST['montant'],$this->post('motif'),$this->post('date'),$_POST['mode']??'',Auth::user()['id']);
        $this->redirect('caisse/index');
      }catch(Throwable $e){ $err=$this->errMsg($e); } }
    $a=$_GET['du']??date('Y-m-01'); $b=$_GET['au']??date('Y-m-d'); if(!strtotime($a)) $a=date('Y-m-01'); if(!strtotime($b)) $b=date('Y-m-d');
    $c=$_GET['c']??''; $rows=Caisse::journal($a,$b,$c); $in=$out=0;
    foreach($rows as $r){ if($r['sens']==='entree') $in+=$r['montant']; else $out+=$r['montant']; }
    $this->render('caisse/index',compact('err','a','b','c','rows','in','out')); }
}

<?php
class EcheanceController extends Controller {
  function index(){ $err='';
    if($this->isPost()&&isset($_POST['pay'])){ try{ Transaction::payGroup((int)$_POST['tiers_id'],(float)$_POST['montant'],$_POST['mode']??'',trim($_POST['reference']??''),Auth::user()['id']); $this->redirect('echeance/index',['type'=>$_GET['type']??'']); }catch(Throwable $e){ $err=$this->errMsg($e); } }
    $this->render('echeance/index',['err'=>$err,'rows'=>Transaction::dueGroups($_GET['type']??'')]); }
}

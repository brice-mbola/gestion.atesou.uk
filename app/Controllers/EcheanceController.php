<?php
class EcheanceController extends Controller {
  function index(){ $err='';
    if($this->isPost()&&isset($_POST['pay'])){ try{ Transaction::pay((int)$_POST['id'],(float)$_POST['montant'],$_POST['mode']??'',trim($_POST['reference']??'')); $this->redirect('echeance/index'); }catch(Throwable $e){ $err=$this->errMsg($e); } }
    $this->render('echeance/index',['err'=>$err,'rows'=>Transaction::due($_GET['type']??'')]); }
}

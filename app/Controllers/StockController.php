<?php
class StockController extends Controller {
  protected $roles = ['stockage','comptable'];
  function index(){ $err=''; $edit=Auth::can(['stockage']);
    if($this->isPost()&&$edit){ try{
        Stock::adjust((int)$_POST['produit_id'],isset($_POST['retrait'])?-1:1,round((float)$_POST['qte'],2),$this->post('motif'),$this->post('date'),Auth::user()['id']);
        $this->redirect('stock/index');
      }catch(Throwable $e){ $err=$this->errMsg($e); } }
    $a=$_GET['du']??date('Y-m-01'); $b=$_GET['au']??date('Y-m-d'); if(!strtotime($a)) $a=date('Y-m-01'); if(!strtotime($b)) $b=date('Y-m-d'); $fp=(int)($_GET['p']??0);
    $this->render('stock/index',['err'=>$err,'edit'=>$edit,'ps'=>Stock::levels(),'rows'=>Stock::register($a,$b,$fp),'a'=>$a,'b'=>$b,'fp'=>$fp]); }
}

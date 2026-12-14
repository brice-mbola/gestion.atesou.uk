<?php
class EmployeController extends Controller {
  function index(){ $err='';
    if($this->isPost()){ try{
        if(isset($_POST['toggle'])) Employe::toggle((int)$_POST['toggle']);
        elseif(isset($_POST['delete'])) Employe::delete((int)$_POST['delete']);
        else Employe::save($_POST,$_FILES['photo']??null);
        $this->redirect('employe/index');
      }catch(Throwable $e){ $err=$this->errMsg($e); } }
    $edit=isset($_GET['edit'])?Employe::find((int)$_GET['edit']):null; $this->render('employe/index',['err'=>$err,'rows'=>Employe::all(),'edit'=>$edit]); }
  function show(){ $e=Employe::find((int)($_GET['id']??0)); if(!$e) $this->redirect('employe/index'); $err='';
    if($this->isPost()){ try{
        if(isset($_POST['annuler'])) Paie::annuler((int)$_POST['annuler'],$this->post('motif'),Auth::user()['id']); else Paie::payer($e['id'],$_POST,Auth::user()['id']);
        $this->redirect('employe/show',['id'=>$e['id']]);
      }catch(Throwable $x){ $err=$this->errMsg($x); } }
    $this->render('employe/show',['e'=>$e,'err'=>$err,'rows'=>Paie::historique($e['id']),'r'=>Paie::resume($e['id'],date('Y-m'))]); }
  function paie(){ $mois=preg_match('/^\d{4}-\d{2}$/',$_GET['mois']??'')?$_GET['mois']:date('Y-m'); $err='';
    if($this->isPost()){ try{ Paie::payer((int)($_POST['employe_id']??0),$_POST,Auth::user()['id']); $this->redirect('employe/paie',['mois'=>$mois]); }catch(Throwable $x){ $err=$this->errMsg($x); } }
    $this->render('employe/paie',['err'=>$err,'mois'=>$mois,'rows'=>Paie::mois($mois)]); }
}

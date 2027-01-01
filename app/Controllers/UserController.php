<?php
class UserController extends Controller {
  protected $roles = [];
  function index(){ $err='';
    if($this->isPost()){ try{
        if(isset($_POST['toggle'])) User::toggle((int)$_POST['toggle'],Auth::user()['id']);
        elseif(isset($_POST['setemail'])) User::setEmail((int)$_POST['setemail'],$this->post('email'));
        elseif(isset($_POST['setemploye'])) User::setEmploye((int)$_POST['setemploye'],(int)($_POST['employe_id']??0));
        elseif(isset($_POST['reset'])) User::reset((int)$_POST['reset'],(string)$_POST['mdp']);
        else User::create($this->post('login'),$this->post('nom'),(string)$_POST['mdp'],$this->post('role'),$this->post('email'),(int)($_POST['employe_id']??0));
        $this->redirect('user/index');
      }catch(Throwable $e){ $err=$this->errMsg($e,'Cet identifiant existe déjà'); } }
    $this->render('user/index',['err'=>$err,'us'=>User::all(),'R'=>User::roles(),'emps'=>User::employes()]); }
}

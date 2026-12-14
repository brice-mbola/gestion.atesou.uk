<?php
class UsinageController extends Controller {
  protected $roles = ['stockage'];
  function annuler(){ if($this->isPost()){ try{ Usinage::cancel((int)$_POST['id'],$this->post('motif'),Auth::user()['id']); }catch(Throwable $e){ $_SESSION['flash']=$this->errMsg($e); } } $this->redirect('usinage/index'); }
  function index(){ $err=$_SESSION['flash']??''; unset($_SESSION['flash']);
    if($this->isPost()){ try{ Usinage::create($_POST); $this->redirect('usinage/index'); }catch(Throwable $e){ $err=$this->errMsg($e); } }
    $this->render('usinage/index',['err'=>$err,'sp'=>Stock::level(Produit::idByName('Paddy')),'rap'=>Usinage::report($_GET['per']??'jour'),'rows'=>Usinage::history()]); }
}

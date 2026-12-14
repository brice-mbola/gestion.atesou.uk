<?php
class ProduitController extends Controller {
  function index(){ $err='';
    if($this->isPost()){ try{ Produit::handle($_POST); $this->redirect('produit/index'); }catch(Throwable $e){ $err=$this->errMsg($e,'Ce nom existe déjà'); } }
    $this->render('produit/index',['err'=>$err,'us'=>Produit::units(),'ps'=>Produit::all()]); }
}

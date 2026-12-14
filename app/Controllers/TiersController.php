<?php
class TiersController extends Controller {
  function index(){ $err='';
    if($this->isPost()){ try{ if(isset($_POST['delete'])) Tiers::delete((int)$_POST['delete']); else Tiers::save($_POST,$_FILES['photo']??null); $this->redirect('tiers/index'); }catch(Throwable $e){ $err=$this->errMsg($e,'Ce nom existe déjà pour ce type'); } }
    $edit=isset($_GET['edit'])?Tiers::find((int)$_GET['edit']):null;
    $this->render('tiers/index',['err'=>$err,'rows'=>Tiers::all($_GET['type']??''),'edit'=>$edit]); }
  function show(){ $x=Tiers::find((int)($_GET['id']??0)); if(!$x) $this->redirect('tiers/index');
    $this->render('tiers/show',['x'=>$x,'rows'=>Tiers::history($x['id'])]); }
}

<?php
class TiersController extends Controller {
  function index(){ $err='';
    if($this->isPost()){ try{ if(isset($_POST['delete'])) Tiers::delete((int)$_POST['delete']); else Tiers::save($_POST,$_FILES['photo']??null); $this->redirect('tiers/index',['type'=>$_GET['type']??'']); }catch(Throwable $e){ $err=$this->errMsg($e,'Ce nom existe déjà pour ce type'); } }
    $edit=isset($_GET['edit'])?Tiers::find((int)$_GET['edit']):null;
    $type=in_array($_GET['type']??'',['client','fournisseur'])?$_GET['type']:''; $cat=trim($_GET['cat']??''); $q=trim($_GET['q']??'');
    $rows=Tiers::listeComptes($type,$cat,$q); $tot=['rec'=>0,'avc'=>0,'pay'=>0,'avf'=>0];
    foreach($rows as $r){ if($r['occasionnel']) continue; if($r['type']==='client'){ if($r['solde']>0) $tot['rec']+=$r['solde']; else $tot['avc']-=$r['solde']; } else { if($r['solde']>0) $tot['pay']+=$r['solde']; else $tot['avf']-=$r['solde']; } }
    $this->render('tiers/index',['err'=>$err,'rows'=>$rows,'edit'=>$edit,'type'=>$type,'cat'=>$cat,'q'=>$q,'tot'=>$tot,'modifType'=>$edit?Tiers::typeModifiable($edit['id']):false]); }
  function show(){ $x=Tiers::find((int)($_GET['id']??0)); if(!$x) $this->redirect('tiers/index');
    $this->render('tiers/show',['x'=>$x,'rows'=>Tiers::history($x['id']),'solde'=>Compte::solde($x['id'])]); }
}

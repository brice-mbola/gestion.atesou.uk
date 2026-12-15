<?php
class TransactionController extends Controller {
  function achat(){ $this->page('achat'); }
  function vente(){ $this->page('vente'); }
  protected function page($type){ $err=''; $tt=$type==='vente'?'client':'fournisseur'; $cr=$tt==='client'?'riz_blanc':'paddy';
    $mode=in_array($_GET['mode']??'',['simple','suivi','transport'])?$_GET['mode']:'simple'; if($type==='achat'&&$mode==='transport') $mode='simple'; $q=trim($_GET['q']??'');
    if($this->isPost()){ try{
        if(isset($_POST['nouveau'])){ $id=Tiers::save(['nom'=>$_POST['nom']??'','type'=>$tt,'categorie'=>$cr,'telephone'=>$_POST['telephone']??'']); $this->redirect('compte/journal',['id'=>$id,'ouvrir'=>'chargement']); }
        $id=Transaction::create($type,$_POST); $this->redirect('transaction/voir',['id'=>$id]);
      }catch(Throwable $e){ $err=$this->errMsg($e,'Ce nom existe déjà'); } }
    $this->render('transaction/index',['type'=>$type,'tt'=>$tt,'err'=>$err,'mode'=>$mode,'q'=>$q,'cr'=>$cr,'ps'=>Produit::all(),'ts'=>Tiers::registered($tt,$tt==='client'?'vente_simple':'achat_simple'),
      'suivis'=>$mode==='suivi'?Tiers::listeComptes($tt,$cr,$q):[],'transp'=>$mode==='transport'?Tiers::listeComptes('client','transport',$q):[],'rows'=>$mode==='simple'?Transaction::list($type):[]]); }
  function voir(){ $id=(int)($_GET['id']??0); $err='';
    if($this->isPost()){ try{
        if(isset($_POST['pay'])) Transaction::pay($id,(float)$_POST['montant'],$_POST['mode']??'',trim($_POST['reference']??''));
        elseif(isset($_POST['annuler'])) Transaction::cancel($id,$this->post('motif'),Auth::user()['id']);
        $this->redirect('transaction/voir',['id'=>$id]);
      }catch(Throwable $e){ $err=$this->errMsg($e); } }
    $t=Transaction::find($id); if(!$t) $this->redirect('dashboard/index');
    $this->render('transaction/voir',compact('t','err')); }
  function facture(){ $t=Transaction::find((int)($_GET['id']??0)); if(!$t) $this->redirect('dashboard/index'); $this->renderPlain('transaction/facture',['t'=>$t,'title'=>$t['numero']]); }
  function recu(){ $r=Transaction::receipt((int)($_GET['id']??0)); if(!$r) $this->redirect('dashboard/index'); $this->renderPlain('transaction/recu',['r'=>$r,'title'=>$r['numero']]); }
}

<?php
class TransactionController extends Controller {
  function achat(){ $this->page('achat'); }
  function vente(){ $this->page('vente'); }
  protected function page($type){ $err='';
    if($this->isPost()){ try{ $id=Transaction::create($type,$_POST); $this->redirect('transaction/voir',['id'=>$id]); }catch(Throwable $e){ $err=$this->errMsg($e); } }
    $tt=$type==='vente'?'client':'fournisseur';
    $this->render('transaction/index',['type'=>$type,'tt'=>$tt,'err'=>$err,'ps'=>Produit::all(),'ts'=>Tiers::registered($tt,$tt==='client'?'vente_simple':'achat_simple'),'rows'=>Transaction::list($type)]); }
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

<?php
class CompteController extends Controller {
  function clients(){ $q=trim($_GET['q']??''); $this->render('compte/liste',['type'=>'client','titre'=>'Crédits clients','action'=>'compte/clients','rows'=>Compte::liste('client',$q),'q'=>$q]); }
  function fournisseurs(){ $q=trim($_GET['q']??''); $this->render('compte/liste',['type'=>'fournisseur','titre'=>'Comptes fournisseurs','action'=>'compte/fournisseurs','rows'=>Compte::liste('fournisseur',$q),'q'=>$q]); }
  function journal(){ $id=(int)($_GET['id']??0); $t=Tiers::find($id); if(!$t||$t['occasionnel']) $this->redirect('compte/clients'); $err='';
    if($this->isPost()){ try{ $this->traiter($t); $this->redirect('compte/journal',['id'=>$id]); }catch(Throwable $e){ $err=$this->errMsg($e); } }
    $cl=$t['type']==='client'; $rows=Compte::journal($id);
    $this->render('compte/journal',['t'=>$t,'cl'=>$cl,'err'=>$err,'rows'=>$rows,'r'=>Compte::resume($id,$cl),'cmds'=>$cl?Compte::commandes($id):[],'ps'=>Produit::all()]); }
  function imprimer(){ $id=(int)($_GET['id']??0); $t=Tiers::find($id); if(!$t||$t['occasionnel']) $this->redirect('compte/clients'); $cl=$t['type']==='client';
    $this->renderPlain('compte/imprimer',['t'=>$t,'cl'=>$cl,'rows'=>Compte::journal($id),'r'=>Compte::resume($id,$cl),'title'=>'Registre - '.$t['nom']]); }
  protected function traiter($t){ $u=Auth::user()['id']; $id=$t['id'];
    switch($_POST['act']??''){
      case 'commande': Compte::commande($id,$_POST,$u); break;
      case 'chargement': Compte::chargement($id,$_POST,$u); break;
      case 'versement': Compte::versement($id,$_POST,$u); break;
      case 'frais': Compte::frais($id,$_POST,$u); break;
      case 'confirmer': Compte::confirmerPrix($id,(int)($_POST['tx']??0),(float)($_POST['prix']??0),$u); break;
      case 'valider': Compte::validerFin($id,(int)($_POST['tx']??0),$u); break;
      case 'annuler_versement': Compte::annulerVersement($id,(int)($_POST['vid']??0),$this->post('motif'),$u); break;
      case 'statut_commande': Compte::commandeStatut($id,(int)($_POST['cid']??0),$_POST['statut']??'',$this->post('motif'),$u); break;
      default: throw new Exception('Action inconnue'); } }
}

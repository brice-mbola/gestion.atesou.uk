<?php
class DashboardController extends Controller {
  protected $roles = ['comptable','stockage'];
  function index(){ $fin=Auth::can(['comptable']); $this->render('dashboard/index',['k'=>Report::kpis($fin),'stocks'=>Stock::levels(),'fin'=>$fin,'nv'=>$fin?Compte::aValider():0]); }
}

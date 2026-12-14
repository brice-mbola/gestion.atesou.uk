<?php $tot=['client'=>0,'fournisseur'=>0,'retard'=>0]; $today=date('Y-m-d');
foreach($rows as $r){ $re=$r['montant']-$r['paye']; $tot[$r['tt']]+=$re; if($r['echeance']&&$r['echeance']<$today) $tot['retard']+=$re; } ?>
<h2>Échéances de paiement</h2><?php if($err): ?><div class="err"><?=h($err)?></div><?php endif; ?>
<div class="g"><div class="card k">À recevoir des clients<b><?=nb($tot['client'])?></b></div><div class="card k">À payer aux fournisseurs<b><?=nb($tot['fournisseur'])?></b></div><div class="card k">En retard<b class="late"><?=nb($tot['retard'])?></b></div></div>
<div class="card w"><p>Afficher : <a href="<?=h(u('echeance/index'))?>">tout</a> · <a href="<?=h(u('echeance/index',['type'=>'client']))?>">clients</a> · <a href="<?=h(u('echeance/index',['type'=>'fournisseur']))?>">fournisseurs</a></p>
<table><tr><th>Échéance</th><th>Statut</th><th>Tiers</th><th>Opération</th><th>Reste</th><th>Payer</th></tr>
<?php foreach($rows as $r): $re=$r['montant']-$r['paye'];
 if(!$r['echeance']) $st='Sans date'; elseif($r['echeance']<$today) $st='<span class="late">En retard</span>'; elseif($r['echeance']<=date('Y-m-d',strtotime('+7 days'))) $st='Cette semaine'; else $st='À venir'; ?>
<tr><td><?=h($r['echeance'])?></td><td><?=$st?></td><td><a href="<?=h(u('tiers/show',['id'=>$r['tiers_id']]))?>"><?=h($r['tiers'])?></a> (<?=h($r['tt'])?>)</td><td><a href="<?=h(u('transaction/voir',['id'=>$r['id']]))?>"><?=h($r['numero'])?></a> <?=h($r['resume'])?></td><td><?=nb($re)?></td><td><?php pay_form($r['id'],$re); ?></td></tr>
<?php endforeach; ?></table></div>

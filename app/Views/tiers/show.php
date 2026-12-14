<?php $solde=0; foreach($rows as $r) if($r['statut']==='valide') $solde+=$r['montant']-$r['paye']; ?>
<h2><?php if($x['photo']): ?><img src="uploads/tiers/<?=h($x['photo'])?>" alt="" style="height:60px;width:60px;object-fit:cover;border-radius:50%;vertical-align:middle"> <?php endif; ?><?=h($x['nom'])?> <small>(<?=h($x['type'])?>)</small></h2>
<div class="card"><?=h($x['telephone']?:'Pas de téléphone')?> · <?=h($x['adresse']?:"Pas d'adresse")?><br>
<?=$x['type']==='client'?'Crédit dû par ce client':'Dette envers ce fournisseur'?> : <b><?=nb($solde)?></b> · <a href="<?=h(u('tiers/index'))?>">Retour</a></div>
<div class="card w"><table><tr><th>Date</th><th>N°</th><th>Produits</th><th>Montant</th><th>Payé</th><th>Reste</th><th>Statut</th></tr>
<?php foreach($rows as $r): $ann=$r['statut']==='annule'; ?><tr<?=$ann?' class="late"':''?>><td><?=h($r['date'])?></td><td><a href="<?=h(u('transaction/voir',['id'=>$r['id']]))?>"><?=h($r['numero'])?></a></td><td><?=h($r['resume'])?></td><td><?=nb($r['montant'])?></td><td><?=nb($r['paye'])?></td><td><?=$ann?'—':nb($r['montant']-$r['paye'])?></td><td><?=$ann?'Annulé':'Valide'?></td></tr><?php endforeach; ?></table></div>

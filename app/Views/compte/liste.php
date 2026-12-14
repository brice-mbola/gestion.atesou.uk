<h2><?=h($titre)?></h2>
<form method="get" class="card"><input type="hidden" name="r" value="<?=h($action)?>"><input name="q" value="<?=h($q)?>" placeholder="Rechercher un nom ou un téléphone" style="width:260px"><button>Rechercher</button></form>
<div class="card w"><table><tr><th>Nom</th><th>Téléphone</th><th>Total chargé</th><th><?=$type==='client'?'Total facturé':'Valeur chargée'?></th><th><?=$type==='client'?'Reçu / avances':'Versé / avances'?></th><th>Solde actuel</th><th>État</th></tr>
<?php $tc=$tf=$tr=$ts=0; foreach($rows as $x): $tc+=$x['charge']; $tf+=$x['facture']; $tr+=$x['recu']; $ts+=$x['solde']; $u=h(u('compte/journal',['id'=>$x['id']])); ?>
<tr style="cursor:pointer" onclick="location.href='<?=$u?>'"><td><a href="<?=$u?>"><?=h($x['nom'])?></a></td><td><?=h($x['telephone'])?></td><td><?=h(qte_fmt($x['charge'],'kg'))?></td><td><?=ar($x['facture'])?></td><td><?=ar($x['recu'])?></td><td><b class="<?=$x['solde']>0.005?'late':''?>"><?=ar($x['solde'])?></b></td><td><?=h($x['etat'])?></td></tr>
<?php endforeach; ?>
<tr><th>Total</th><th></th><th><?=h(qte_fmt($tc,'kg'))?></th><th><?=ar($tf)?></th><th><?=ar($tr)?></th><th><?=ar($ts)?></th><th></th></tr></table>
<?php if(!$rows): ?><p>Aucun compte trouvé.</p><?php endif; ?>
<small>Solde positif = <?=$type==='client'?'le client doit à la rizerie':'la rizerie doit au fournisseur'?> ; négatif = <?=$type==='client'?'le client dispose d\'un crédit':'le fournisseur a reçu une avance supérieure à ses chargements'?>. Cliquez sur une ligne pour ouvrir le journal.</small></div>

<?php $ann=$t['statut']==='annule'; $reste=$t['montant']-$t['paye']; $tiers=$t['occasionnel']?'Autre (comptant)':$t['tiers']; ?>
<h2><?=h($t['numero'])?> <small>(<?=h($t['type'])?>)</small></h2><?php if($err): ?><div class="err"><?=h($err)?></div><?php endif; ?>
<?php if($ann): ?><div class="err">Opération annulée le <?=h($t['annule_le'])?> — motif : <?=h($t['annule_motif'])?></div><?php endif; ?>
<div class="card"><?=h($t['date'])?> · <b><?=h($tiers)?></b> · Total <b><?=nb($t['montant'])?></b> · Payé <?=nb($t['paye'])?> · Reste <b><?=nb($reste)?></b><?=$t['echeance']&&$reste>0.001?' · échéance '.h($t['echeance']):''?><br>
<a href="<?=h(u('transaction/facture',['id'=>$t['id']]))?>" target="_blank">Imprimer la <?=$t['type']==='vente'?'facture':"le bon d'achat"?></a> · <a href="<?=h(u('transaction/'.$t['type']))?>">Retour à la liste</a></div>
<div class="card w"><table><tr><th>Produit</th><th>Quantité</th><th>Prix / unité</th><th>Montant</th></tr>
<?php foreach($t['lignes'] as $l): ?><tr><td><?=h($l['produit'])?></td><td><?=h(qte_fmt($l['qte'],$l['symbole'],$l['cond_nom'],$l['cond_qte']))?></td><td><?=nb($l['prix'])?></td><td><?=nb($l['montant'])?></td></tr><?php endforeach; ?><?php if($t['libelle']): ?><tr><td colspan="4"><?=h($t['libelle'])?></td></tr><?php endif; ?></table></div>
<div class="card w"><h3>Paiements</h3><table><tr><th>Date</th><th>Mode</th><th>Référence</th><th>Montant</th><th></th></tr>
<?php foreach($t['paiements'] as $p): ?><tr><td><?=h($p['date'])?></td><td><?=h(modes()[$p['mode']]??$p['mode'])?></td><td><?=h($p['reference'])?></td><td><?=nb($p['montant'])?></td><td><a href="<?=h(u('transaction/recu',['id'=>$p['id']]))?>" target="_blank">Reçu</a></td></tr><?php endforeach; ?></table>
<?php if(!$ann&&$reste>0.001): ?><p>Enregistrer un paiement : <?php pay_form($t['id'],$reste); ?></p><?php endif; ?></div>
<?php if(!$ann): ?><form method="post" class="card" onsubmit="return confirm('Annuler définitivement cette opération ?')"><b>Annuler l'opération</b> <input name="motif" placeholder="Motif de l'annulation (obligatoire)" required style="width:300px">
<button name="annuler" value="1" style="background:#c0392b">Annuler</button><br><small>Le stock est remis en place et les paiements sont contre-passés en caisse. L'opération reste visible, marquée annulée.</small></form><?php endif; ?>

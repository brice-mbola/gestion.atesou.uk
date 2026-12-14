<?php $achat=$t['type']==='achat'; $dv=cfg('devise'); $tiers=$t['occasionnel']?'Autre (comptant)':$t['tiers']; ?>
<h2><?=$achat?"BON D'ACHAT":'FACTURE'?> n° <?=h($t['numero'])?><?php if($t['statut']==='annule'): ?> <span class="late">— ANNULÉE</span><?php endif; ?></h2>
<p>Date : <?=h($t['date'])?><br><?=$achat?'Fournisseur':'Client'?> : <b><?=h($tiers)?></b><?php if($t['telephone']): ?> · <?=h($t['telephone'])?><?php endif; ?><?php if($t['adresse']): ?><br><?=h($t['adresse'])?><?php endif; ?></p>
<table><tr><th>Produit</th><th class="r">Quantité</th><th class="r">Prix unitaire</th><th class="r">Montant</th></tr>
<?php foreach($t['lignes'] as $l): ?><tr><td><?=h($l['produit'])?></td><td class="r"><?=h(qte_fmt($l['qte'],$l['symbole'],$l['cond_nom'],$l['cond_qte']))?></td><td class="r"><?=nb($l['prix'])?></td><td class="r"><?=nb($l['montant'])?></td></tr><?php endforeach; ?>
<?php if($t['libelle']): ?><tr><td colspan="3"><?=h($t['libelle'])?></td><td class="r"><?=nb($t['montant'])?></td></tr><?php endif; ?>
<tr><th colspan="3" class="r">Total</th><th class="r"><?=nb($t['montant'])?> <?=h($dv)?></th></tr></table>
<?php if($t['paiements']): ?><table><tr><th>Paiement (reçu)</th><th>Date</th><th>Mode</th><th class="r">Montant</th></tr>
<?php foreach($t['paiements'] as $p): ?><tr><td>R-<?=substr($p['date'],0,4)?>-<?=str_pad($p['id'],5,'0',STR_PAD_LEFT)?></td><td><?=h($p['date'])?></td><td><?=h(modes()[$p['mode']]??$p['mode'])?><?=$p['reference']?' · '.h($p['reference']):''?></td><td class="r"><?=nb($p['montant'])?></td></tr><?php endforeach; ?></table><?php endif; ?>
<p><b>Payé : <?=nb($t['paye'])?> <?=h($dv)?> · Reste à payer : <?=nb($t['montant']-$t['paye'])?> <?=h($dv)?></b><?php if($t['montant']-$t['paye']>0.001&&$t['echeance']): ?><br>Échéance : <?=h($t['echeance'])?><?php endif; ?></p>
<?php if($t['statut']==='annule'): ?><p class="late">Annulée le <?=h($t['annule_le'])?> — motif : <?=h($t['annule_motif'])?></p><?php endif; ?>

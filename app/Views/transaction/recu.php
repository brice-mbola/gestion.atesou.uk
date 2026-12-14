<?php $t=$r['t']; $p=$r['p']; $achat=$t['type']==='achat'; $dv=cfg('devise'); $tiers=$t['occasionnel']?'Autre (comptant)':$t['tiers']; ?>
<h2>REÇU DE PAIEMENT n° <?=h($r['numero'])?></h2>
<p>Date : <?=h($p['date'])?><br><?=$achat?'Payé à (fournisseur)':'Reçu de (client)'?> : <b><?=h($tiers)?></b></p>
<table><tr><th>Montant <?=$achat?'versé':'reçu'?></th><td class="r"><b><?=nb($p['montant'])?> <?=h($dv)?></b></td></tr>
<tr><th>Mode de paiement</th><td class="r"><?=h(modes()[$p['mode']]??$p['mode'])?><?=$p['reference']?' · '.h($p['reference']):''?></td></tr>
<tr><th><?=$achat?'Bon d\'achat':'Facture'?></th><td class="r"><?=h($t['numero'])?> (total <?=nb($t['montant'])?> <?=h($dv)?>)</td></tr>
<tr><th>Reste à payer après ce paiement</th><td class="r"><?=nb($r['reste'])?> <?=h($dv)?></td></tr></table>
<?php if($t['statut']==='annule'): ?><p class="late">Opération annulée le <?=h($t['annule_le'])?>.</p><?php endif; ?>
<p style="margin-top:40px">Signature : ______________________</p>

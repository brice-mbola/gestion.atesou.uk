<h2>Tableau de bord</h2><div class="g"><?php foreach($k as $l=>$x): ?><div class="card k"><?=h($l)?><b><?=h($x)?></b></div><?php endforeach; ?></div>
<div class="card"><h3>Stocks</h3><table><tr><th>Produit</th><th>Stock</th><?php if($fin): ?><th>Valeur</th><?php endif; ?></tr>
<?php foreach($stocks as $s): ?><tr><td><?=h($s['nom'])?></td><td><?=h(qte_fmt($s['q'],$s['symbole'],$s['cond_nom'],$s['cond_qte']))?></td><?php if($fin): ?><td><?=nb($s['q']*$s['prix_achat'])?></td><?php endif; ?></tr><?php endforeach; ?></table></div>

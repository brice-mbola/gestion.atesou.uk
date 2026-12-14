<h2>Caisse</h2><?php if($err): ?><div class="err"><?=h($err)?></div><?php endif; ?>
<div class="g"><div class="card k">Caisse espèces<b><?=nb(Caisse::solde('especes'))?></b></div><div class="card k">Caisse virtuelle (mobile money, virement, chèque)<b><?=nb(Caisse::solde('virtuelle'))?></b></div>
<div class="card k">Entrées (période)<b><?=nb($in)?></b></div><div class="card k">Sorties (période)<b><?=nb($out)?></b></div></div>
<form method="post" class="card"><b>Mouvement de caisse</b> <input type="date" name="date" value="<?=date('Y-m-d')?>" required>
<select name="mode"><?php mode_options(); ?></select>
<input type="number" step="0.01" min="0.01" name="montant" placeholder="Montant" required><input name="motif" placeholder="Motif (salaire, carburant, apport, solde initial...)" required style="width:280px">
<button name="ajout" value="1">+ Ajout</button> <button name="retrait" value="1" style="background:#c0392b">− Retrait</button>
<br><small>Espèces = caisse espèces. Mobile money, virement et chèque = caisse virtuelle. Les paiements des achats et ventes s'y ajoutent automatiquement selon leur mode.</small></form>
<div class="card w"><form method="get" style="margin:0 0 8px"><input type="hidden" name="r" value="caisse/index">Du <input type="date" name="du" value="<?=h($a)?>"> au <input type="date" name="au" value="<?=h($b)?>">
<select name="c"><option value="">Les deux caisses</option><option value="especes"<?=$c==='especes'?' selected':''?>>Espèces</option><option value="virtuelle"<?=$c==='virtuelle'?' selected':''?>>Virtuelle</option></select> <button>Filtrer</button></form>
<table><tr><th>Date</th><th>Libellé</th><th>Origine</th><th>Mode</th><th>Entrée</th><th>Sortie</th></tr>
<?php foreach($rows as $r): ?><tr><td><?=h($r['date'])?></td><td><?=h($r['motif'])?></td><td><?=h($r['src'])?></td><td><?=h(modes()[$r['mode']]??$r['mode'])?></td>
<td><?=$r['sens']==='entree'?nb($r['montant']):''?></td><td class="late"><?=$r['sens']==='sortie'?nb($r['montant']):''?></td></tr><?php endforeach; ?></table></div>

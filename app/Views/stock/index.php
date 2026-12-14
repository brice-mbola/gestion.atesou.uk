<?php $L=['achat'=>'Achat','vente'=>'Vente','usinage'=>'Usinage','ajustement'=>'Ajustement','annulation'=>'Annulation']; ?>
<h2>Stock</h2><?php if($err): ?><div class="err"><?=h($err)?></div><?php endif; ?>
<div class="card w"><table><tr><th>Produit</th><th>Stock actuel</th></tr><?php foreach($ps as $p): ?><tr><td><?=h($p['nom'])?></td><td><b><?=h(qte_fmt($p['q'],$p['symbole'],$p['cond_nom'],$p['cond_qte']))?></b></td></tr><?php endforeach; ?></table></div>
<?php if($edit): ?><form method="post" class="card"><b>Ajustement de stock</b> <input type="date" name="date" value="<?=date('Y-m-d')?>" required>
<select name="produit_id"><?php foreach($ps as $p): ?><option value="<?=$p['id']?>"><?=h($p['nom'])?> (<?=h($p['symbole'])?>)</option><?php endforeach; ?></select>
<input type="number" step="0.01" min="0.01" name="qte" placeholder="Quantité" required><input name="motif" placeholder="Motif (inventaire, perte, don, retour...)" required style="width:260px">
<button name="ajout" value="1">+ Ajout</button> <button name="retrait" value="1" style="background:#c0392b">− Retrait</button></form><?php endif; ?>
<div class="card w"><h3>Registre de stock</h3><form method="get" style="margin:0 0 8px"><input type="hidden" name="r" value="stock/index">Du <input type="date" name="du" value="<?=h($a)?>"> au <input type="date" name="au" value="<?=h($b)?>">
<select name="p"><option value="0">Tous les produits</option><?php foreach($ps as $p): ?><option value="<?=$p['id']?>"<?=$p['id']==$fp?' selected':''?>><?=h($p['nom'])?></option><?php endforeach; ?></select> <button>Filtrer</button></form>
<table><tr><th>Date</th><th>Produit</th><th>Opération</th><th>Détail</th><th>Entrée</th><th>Sortie</th></tr>
<?php foreach($rows as $r): ?><tr><td><?=h($r['date'])?></td><td><?=h($r['produit'])?></td><td><?=h($L[$r['source']])?></td><td><?=h($r['motif']?:'n° '.$r['ref_id'])?></td>
<td><?=$r['qte']>0?h(qte_fmt($r['qte'],$r['symbole'],$r['cond_nom'],$r['cond_qte'])):''?></td><td class="late"><?=$r['qte']<0?h(qte_fmt(-$r['qte'],$r['symbole'],$r['cond_nom'],$r['cond_qte'])):''?></td></tr><?php endforeach; ?></table></div>

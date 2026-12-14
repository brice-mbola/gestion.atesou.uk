<h2>Clients et fournisseurs</h2><?php if($err): ?><div class="err"><?=h($err)?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data" class="card"><b><?=$edit?'Modifier':'Nouveau'?></b>
<?php if($edit): ?><input type="hidden" name="id" value="<?=$edit['id']?>"><?php endif; ?>
<input name="nom" placeholder="Nom" required value="<?=h($edit['nom']??'')?>">
<select name="type"><option value="client"<?=($edit['type']??'')==='client'?' selected':''?>>Client</option><option value="fournisseur"<?=($edit['type']??'')==='fournisseur'?' selected':''?>>Fournisseur</option></select>
<select name="categorie" required title="Catégorie"><option value="">— Catégorie —</option><?php foreach(Tiers::CATS as $ty=>$cs): foreach($cs as $k=>$l): ?><option value="<?=h($k)?>" data-type="<?=h($ty)?>"<?=($edit['categorie']??'')===$k?' selected':''?>><?=h($l)?></option><?php endforeach; endforeach; ?></select>
<script>(function(){var f=document.currentScript.closest('form'),t=f.querySelector('[name=type]'),c=f.querySelector('[name=categorie]');function m(){[].forEach.call(c.options,function(o){if(!o.value)return;var ok=o.dataset.type===t.value;o.hidden=!ok;o.disabled=!ok;if(!ok&&o.selected)c.value='';});}t.addEventListener('change',m);m();})();</script>
<input name="telephone" placeholder="Téléphone" value="<?=h($edit['telephone']??'')?>">
<input name="adresse" placeholder="Adresse" value="<?=h($edit['adresse']??'')?>">
<input type="number" step="0.01" min="0" name="plafond" title="Plafond de crédit (0 = illimité)" placeholder="Plafond de crédit (0 = illimité)" value="<?=h($edit['plafond_credit']??0)?>" style="width:170px">
<input type="file" name="photo" accept="image/jpeg,image/png,image/webp" title="Photo de profil">
<?php if(!$edit): ?><input type="number" step="0.01" min="0" name="solde_initial" placeholder="Solde initial (dû)" title="Montant déjà dû (par le client ou au fournisseur)" style="width:150px"><input type="date" name="echeance" title="Échéance du solde initial"><?php endif; ?>
<button>Enregistrer</button><?php if($edit): ?> <a href="<?=h(u('tiers/index'))?>">Annuler</a><?php endif; ?></form>
<div class="card w"><p>Afficher : <a href="<?=h(u('tiers/index'))?>">tous</a> · <a href="<?=h(u('tiers/index',['type'=>'client']))?>">clients</a> · <a href="<?=h(u('tiers/index',['type'=>'fournisseur']))?>">fournisseurs</a></p>
<table><tr><th></th><th>Nom</th><th>Type</th><th>Catégorie</th><th>Téléphone</th><th>Adresse</th><th>Plafond</th><th>Encours (crédit/dette)</th><th></th></tr>
<?php foreach($rows as $r): ?><tr><td><?php if($r['photo']): ?><img src="uploads/tiers/<?=h($r['photo'])?>" alt="" style="height:38px;width:38px;object-fit:cover;border-radius:50%"><?php endif; ?></td><td><?=h($r['nom'])?></td><td><?=h($r['type'])?></td><td><?=h(Tiers::catLabel($r['categorie']))?></td><td><?=h($r['telephone'])?></td><td><?=h($r['adresse'])?></td><td><?=$r['plafond_credit']>0?nb($r['plafond_credit']):'illimité'?></td><td><?=nb($r['solde'])?></td>
<td><a href="<?=h(u('tiers/show',['id'=>$r['id']]))?>">Détail</a> <?php if(!$r['occasionnel']): ?> · <a href="<?=h(u('compte/journal',['id'=>$r['id']]))?>">Journal</a> · <a href="<?=h(u('tiers/index',['edit'=>$r['id']]))?>">Modifier</a>
<form method="post" style="display:inline" onsubmit="return confirm('Supprimer cette fiche ?')"><button name="delete" value="<?=$r['id']?>" style="background:#c0392b">Supprimer</button></form><?php else: ?> (comptant)<?php endif; ?></td></tr><?php endforeach; ?></table></div>

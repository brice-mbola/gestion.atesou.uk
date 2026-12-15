<?php $nq=['type'=>$type,'cat'=>$cat,'q'=>$q]; $ouvert=$edit||$err; ?>
<h2>Clients et fournisseurs</h2><?php if($err): ?><div class="err"><?=h($err)?></div><?php endif; ?>
<div class="g"><div class="card k">À recevoir des clients<b><?=nb($tot['rec'])?></b></div><div class="card k">Avances reçues des clients<b><?=nb($tot['avc'])?></b></div><div class="card k">À payer aux fournisseurs<b><?=nb($tot['pay'])?></b></div><div class="card k">Avances versées aux fournisseurs<b><?=nb($tot['avf'])?></b></div></div>
<details class="card"<?=$ouvert?' open':''?>><summary><b><?=$edit?'Modifier : '.h($edit['nom']):'Nouveau client ou fournisseur'?></b></summary>
<form method="post" enctype="multipart/form-data">
<?php if($edit): ?><input type="hidden" name="id" value="<?=$edit['id']?>"><?php endif; ?>
<input name="nom" placeholder="Nom" required value="<?=h($edit['nom']??'')?>">
<select name="type"<?=($edit&&!$modifType)?' style="pointer-events:none;opacity:.6" tabindex="-1"':''?>><option value="client"<?=($edit['type']??'')==='client'?' selected':''?>>Client</option><option value="fournisseur"<?=($edit['type']??'')==='fournisseur'?' selected':''?>>Fournisseur</option></select>
<select name="categorie" required title="Catégorie"><option value="">— Catégorie —</option><?php foreach(Tiers::CATS as $ty=>$cs): foreach($cs as $k=>$l): ?><option value="<?=h($k)?>" data-type="<?=h($ty)?>"<?=($edit['categorie']??'')===$k?' selected':''?>><?=h($l)?></option><?php endforeach; endforeach; ?></select>
<script>(function(){var f=document.currentScript.closest('form'),t=f.querySelector('[name=type]'),c=f.querySelector('[name=categorie]');function m(){[].forEach.call(c.options,function(o){if(!o.value)return;var ok=o.dataset.type===t.value;o.hidden=!ok;o.disabled=!ok;if(!ok&&o.selected)c.value='';});}t.addEventListener('change',m);m();})();</script>
<input name="telephone" placeholder="Téléphone" value="<?=h($edit['telephone']??'')?>">
<input name="adresse" placeholder="Adresse" value="<?=h($edit['adresse']??'')?>">
<input type="number" step="0.01" min="0" name="plafond" title="Plafond de crédit (0 = illimité)" placeholder="Plafond de crédit (0 = illimité)" value="<?=h($edit['plafond_credit']??0)?>">
<input type="file" name="photo" accept="image/jpeg,image/png,image/webp" title="Photo de profil">
<?php if(!$edit): ?><input type="number" step="0.01" name="solde_initial" placeholder="Solde initial (négatif = avance déjà versée)" title="Positif : montant déjà dû (par le client ou au fournisseur). Négatif : crédit (avance déjà versée)"><input type="date" name="echeance" title="Échéance du solde initial"><?php endif; ?>
<button>Enregistrer</button><?php if($edit): ?> <a href="<?=h(u('tiers/index',$nq))?>">Annuler</a><?php endif; ?>
<?php if($edit): ?><br><small><?=$modifType?'Le type (client / fournisseur) peut encore être changé : cette fiche n\'a pas plus d\'une opération (le solde initial). Le solde initial est alors inversé automatiquement, sans toucher à la caisse.':'Le type est fixé : cette fiche a plus d\'une opération.'?></small><?php endif; ?></form></details>
<div class="card w"><form method="get" style="margin:0"><input type="hidden" name="r" value="tiers/index">
<p><b>Afficher :</b> <a href="<?=h(u('tiers/index',['q'=>$q]))?>">tous</a> · <a href="<?=h(u('tiers/index',['type'=>'client','q'=>$q]))?>">clients</a> · <a href="<?=h(u('tiers/index',['type'=>'fournisseur','q'=>$q]))?>">fournisseurs</a></p>
<p><?php foreach(Tiers::CATS as $ty=>$cs): foreach($cs as $k=>$l): ?><a href="<?=h(u('tiers/index',['type'=>$ty,'cat'=>$k,'q'=>$q]))?>"<?=$cat===$k?' style="font-weight:700;text-decoration:underline"':''?>><?=h($l)?></a> &nbsp;<?php endforeach; endforeach; ?></p>
<input type="hidden" name="type" value="<?=h($type)?>"><input type="hidden" name="cat" value="<?=h($cat)?>"><input name="q" value="<?=h($q)?>" placeholder="Rechercher un nom ou un téléphone" style="width:260px"><button>Rechercher</button></form>
<table><tr><th></th><th>Nom</th><th>Catégorie</th><th>Téléphone</th><th>Solde</th><th>État</th><th></th></tr>
<?php foreach($rows as $r): $jr=!$r['occasionnel']&&Tiers::suivi($r); ?><tr><td><?php if($r['photo']): ?><img src="uploads/tiers/<?=h($r['photo'])?>" alt="" style="height:38px;width:38px;object-fit:cover;border-radius:50%"><?php endif; ?></td>
<td><b><?=h($r['nom'])?></b><br><small><?=$r['type']==='client'?'Client':'Fournisseur'?></small></td><td><?=h(Tiers::catLabel($r['categorie']))?></td><td><?=h($r['telephone'])?></td>
<td><b class="<?=$r['solde']>0.005&&!$r['occasionnel']?'late':''?>"><?=nb($r['solde'])?></b></td><td><?=h($r['etat'])?></td>
<td><?php if($jr): ?><a href="<?=h(u('compte/journal',['id'=>$r['id']]))?>">Journal</a><?php else: ?><a href="<?=h(u('tiers/show',['id'=>$r['id']]))?>">Détail</a><?php endif; ?>
<?php if(!$r['occasionnel']): ?> · <a href="<?=h(u('tiers/index',$nq+['edit'=>$r['id']]))?>">Modifier</a>
<form method="post" style="display:inline" onsubmit="return confirm('Supprimer cette fiche ?')"><button name="delete" value="<?=$r['id']?>" style="background:#c0392b;width:auto">Supprimer</button></form><?php endif; ?></td></tr><?php endforeach; ?></table>
<?php if(!$rows): ?><p>Aucun compte trouvé.</p><?php endif; ?>
<small>Solde positif : le client doit à la rizerie (ou la rizerie doit au fournisseur). Négatif : avance déjà versée. « Journal » pour le riz blanc et le paddy (commandes, chargements, versements), « Détail » pour les autres comptes.</small></div>

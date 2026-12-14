<h2>Employés <a href="<?=h(u('employe/paie'))?>" style="font-size:.7em">Paie du mois</a></h2><?php if($err): ?><div class="err"><?=h($err)?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data" class="card"><b><?=$edit?'Modifier':'Nouvel employé'?></b><?php if($edit): ?><input type="hidden" name="id" value="<?=$edit['id']?>"><?php endif; ?>
<input name="nom" placeholder="Nom" required value="<?=h($edit['nom']??'')?>"><input name="poste" placeholder="Poste" value="<?=h($edit['poste']??'')?>">
<input name="telephone" placeholder="Téléphone" value="<?=h($edit['telephone']??'')?>"><input name="adresse" placeholder="Adresse" value="<?=h($edit['adresse']??'')?>">
<input type="date" name="date_embauche" title="Date d'embauche" value="<?=h($edit['date_embauche']??'')?>"><input type="number" step="0.01" min="0" name="salaire_base" placeholder="Salaire mensuel" style="width:140px" value="<?=h($edit['salaire_base']??'')?>">
<input type="file" name="photo" accept="image/jpeg,image/png,image/webp" title="Photo"><button>Enregistrer</button><?php if($edit): ?> <a href="<?=h(u('employe/index'))?>">Annuler</a><?php endif; ?></form>
<div class="card w"><table><tr><th></th><th>Nom</th><th>Poste</th><th>Téléphone</th><th>Salaire mensuel</th><th>Actif</th><th></th></tr>
<?php foreach($rows as $r): ?><tr><td><?php if($r['photo']): ?><img src="uploads/employes/<?=h($r['photo'])?>" alt="" style="height:38px;width:38px;object-fit:cover;border-radius:50%"><?php endif; ?></td><td><?=h($r['nom'])?></td><td><?=h($r['poste'])?></td><td><?=h($r['telephone'])?></td><td><?=nb($r['salaire_base'])?></td><td><?=$r['actif']?'oui':'non'?></td>
<td><a href="<?=h(u('employe/show',['id'=>$r['id']]))?>">Fiche</a> · <a href="<?=h(u('employe/index',['edit'=>$r['id']]))?>">Modifier</a>
<form method="post" style="display:inline"><button name="toggle" value="<?=$r['id']?>"><?=$r['actif']?'Désactiver':'Activer'?></button></form>
<form method="post" style="display:inline" onsubmit="return confirm('Supprimer cet employé ?')"><button name="delete" value="<?=$r['id']?>" style="background:#c0392b">Supprimer</button></form></td></tr><?php endforeach; ?></table></div>

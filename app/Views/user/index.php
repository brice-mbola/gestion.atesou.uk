<h2>Utilisateurs</h2><?php if($err): ?><div class="err"><?=h($err)?></div><?php endif; ?>
<form method="post" class="card"><b>Nouvel utilisateur</b> <input name="login" placeholder="Identifiant" required><input name="nom" placeholder="Nom" required>
<input type="password" name="mdp" placeholder="Mot de passe (8+)" required><select name="role"><?php foreach($R as $k=>$l): ?><option value="<?=$k?>"><?=h($l)?></option><?php endforeach; ?></select><button>Créer</button></form>
<div class="card w"><table><tr><th>Identifiant</th><th>Nom</th><th>Rôle</th><th>Actif</th><th>Nouveau mot de passe</th><th></th></tr>
<?php foreach($us as $x): ?><tr><td><?=h($x['login'])?></td><td><?=h($x['nom'])?></td><td><?=h($R[$x['role']])?></td><td><?=$x['actif']?'oui':'non'?></td>
<td><form method="post" style="margin:0"><input type="password" name="mdp" placeholder="8+ caractères" style="width:130px"><button name="reset" value="<?=$x['id']?>">Changer</button></form></td>
<td><form method="post" style="margin:0"><button name="toggle" value="<?=$x['id']?>"><?=$x['actif']?'Désactiver':'Activer'?></button></form></td></tr><?php endforeach; ?></table>
<p><small>Administrateur : tout. Comptable : achats, ventes, caisse, échéances, tiers, prix. Stockage : décorticage et stock.</small></p></div>

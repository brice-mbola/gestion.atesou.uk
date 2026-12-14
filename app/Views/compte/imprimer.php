<h2>REGISTRE INDIVIDUEL <?=$cl?'DU CLIENT':'DU FOURNISSEUR'?></h2>
<p><b><?=$cl?'Client':'Fournisseur'?> :</b> <?=h($t['nom'])?> <?=h($t['telephone'])?> · édité le <?=date('d/m/Y')?><br>
<small>Lecture du solde : positif = <?=$cl?'le client doit à la rizerie':'la rizerie doit au fournisseur'?> ; négatif = <?=$cl?'le client dispose d\'un crédit':'le fournisseur a reçu une avance non couverte par des chargements'?>.</small></p>
<table><tr><th>Date</th><th>Action effectuée</th><th>Sommes versées / avance</th><th>Quantité</th><th>Prix</th><th class="r">Reste cumulatif</th></tr>
<?php foreach($rows as $e): ?><tr><td><?=h(substr($e['date'],8,2).'/'.substr($e['date'],5,2))?></td><td><?=h($e['action'])?></td><td><?=h($e['verse'])?></td><td><?=h($e['qte'])?></td><td><?=h($e['prix'])?></td><td class="r"><b><?=ar($e['reste'])?></b></td></tr><?php endforeach; ?></table>
<p><b>Solde actuel : <?=ar($r['solde'])?> (<?=h($r['etat'])?>)</b> · Total chargé : <?=h(qte_fmt($r['charge'],'kg'))?></p>

<h2><?=$type==='achat'?'Achats (producteurs et fournisseurs)':'Ventes (clients)'?></h2>
<?php if($err): ?><div class="err"><?=h($err)?></div><?php endif; ?>
<form method="post" class="card"><input type="date" name="date" value="<?=date('Y-m-d')?>" required>
<select name="tiers_id" id="ti" required><option value="">— <?=ucfirst($tt)?> —</option><?php foreach($ts as $x): ?><option value="<?=$x['id']?>"><?=h($x['nom'])?></option><?php endforeach; ?><option value="autre">Autre (comptant, espèces)</option></select>
<select id="model" style="display:none"><?php foreach($ps as $p): ?><option value="<?=$p['id']?>" data-u="<?=h($p['symbole'])?>" data-cn="<?=h($p['cond_nom'])?>" data-cq="<?=h($p['cond_qte']+0)?>" data-p="<?=$type==='achat'?$p['prix_achat']:$p['prix_vente']?>"><?=h($p['nom'])?> (<?=h($p['symbole'])?>)</option><?php endforeach; ?></select>
<table id="lg"><tr><th>Produit</th><th>Quantité</th><th>Prix / unité</th><th>Montant</th><th></th></tr></table>
<button type="button" id="add">+ Ajouter un produit</button>
<p>Total : <b id="tot">0.00</b> · Payé <input type="number" step="0.01" name="paye" id="pa" value="0" style="width:100px">
<select name="mode" id="md"><?php mode_options(); ?></select><input name="reference" placeholder="Réf. (chèque, n° transfert)" style="width:150px"> Échéance du solde <input type="date" name="echeance" id="ec"> <button>Enregistrer</button></p>
<small>Plusieurs produits possibles sur un même document. Les « Autres » (non enregistrés) paient la totalité, en espèces. Le crédit est réservé aux clients et fournisseurs enregistrés.</small></form>
<div class="card w"><table><tr><th>N°</th><th>Date</th><th><?=ucfirst($tt)?></th><th>Produits</th><th>Total</th><th>Payé</th><th>Reste</th><th>Échéance</th><th></th></tr>
<?php foreach($rows as $r): $reste=$r['montant']-$r['paye']; $ann=$r['statut']==='annule'; ?><tr<?=$ann?' class="late"':''?>><td><a href="<?=h(u('transaction/voir',['id'=>$r['id']]))?>"><?=h($r['numero'])?></a><?=$ann?' (annulé)':''?></td><td><?=h($r['date'])?></td><td><?=h($r['tiers'])?></td><td><?=h($r['resume'])?></td><td><?=nb($r['montant'])?></td><td><?=nb($r['paye'])?></td><td><?=$ann?'—':nb($reste)?></td>
<td class="<?=(!$ann&&$reste>0.001&&$r['echeance']&&$r['echeance']<date('Y-m-d'))?'late':''?>"><?=h($r['echeance'])?></td><td><a href="<?=h(u('transaction/facture',['id'=>$r['id']]))?>" target="_blank">Imprimer</a></td></tr><?php endforeach; ?></table></div>
<script>var $=function(i){return document.getElementById(i)},n=0;
function t(){var tot=0;document.querySelectorAll('#lg tr').forEach(function(tr){var q=tr.querySelector('.q');if(!q)return;var f=tr.querySelector('.u').value==='cond'?(+tr.querySelector('select').selectedOptions[0].dataset.cq||1):1;var m=(+q.value||0)*f*(+tr.querySelector('.p').value||0);tr.querySelector('.m').textContent=m.toFixed(2);tot+=m});$('tot').textContent=tot.toFixed(2);if($('ti').value==='autre')$('pa').value=tot.toFixed(2)}
function price(tr){var o=tr.querySelector('select').selectedOptions[0],u=tr.querySelector('.u');tr.querySelector('.p').value=o.dataset.p;tr.querySelector('.p').title='Prix par '+o.dataset.u;
u.innerHTML='<option value="base">'+o.dataset.u+'</option>'+(+o.dataset.cq>0?'<option value="cond">'+o.dataset.cn+' ('+o.dataset.cq+' '+o.dataset.u+')</option>':'');t()}
function addLine(){var tr=document.createElement('tr'),s=$('model').cloneNode(true);s.removeAttribute('id');s.style.display='';s.name='lignes['+n+'][produit_id]';
tr.innerHTML='<td></td><td><input type="number" step="0.01" min="0" name="lignes['+n+'][qte]" class="q" style="width:100px"> <select name="lignes['+n+'][unite]" class="u"></select></td><td><input type="number" step="0.01" min="0" name="lignes['+n+'][prix]" class="p" style="width:100px"></td><td class="m">0.00</td><td><button type="button" class="x">✕</button></td>';
tr.firstChild.appendChild(s);$('lg').appendChild(tr);n++;s.onchange=function(){price(tr)};tr.querySelector('.q').oninput=t;tr.querySelector('.u').onchange=t;tr.querySelector('.p').oninput=t;tr.querySelector('.x').onclick=function(){tr.remove();t()};price(tr)}
function a(){var o=$('ti').value==='autre';if(o){$('md').value='especes';t()}$('md').style.pointerEvents=o?'none':'';$('pa').readOnly=o;$('ec').disabled=o}
$('add').onclick=addLine;$('ti').onchange=a;addLine();</script>

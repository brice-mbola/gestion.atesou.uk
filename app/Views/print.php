<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><title><?=h($title??'Document')?></title><style>
body{font:14px system-ui,sans-serif;max-width:800px;margin:20px auto;padding:0 16px;color:#111}table{width:100%;border-collapse:collapse;margin:10px 0}td,th{padding:6px;border-bottom:1px solid #ccc;text-align:left}
.r{text-align:right}.late{color:#c0392b}.head{border-bottom:2px solid #111;padding-bottom:8px;margin-bottom:12px}button{padding:6px 12px}@media print{.noprint{display:none}}</style></head><body>
<p class="noprint"><button onclick="window.print()">Imprimer</button> <a href="javascript:history.back()">Retour</a></p>
<div class="head"><b style="font-size:1.4em"><?=h(cfg('entreprise','Rizerie'))?></b><br><?=h(cfg('adresse'))?> <?=h(cfg('telephone'))?></div><?=$content?></body></html>

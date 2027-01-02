# Rizerie 1.2.7 (gestion 1.2.5 + transport 1.2.5 inchangé) — interface téléphone allégée

## Gestion 1.2.5
- Fiche client / fournisseur (journal) : une barre de quatre boutons **Commande · Chargement · Paiement · Frais** ; un seul formulaire ouvert à la fois (un second clic le referme). Avant, quatre formulaires étaient ouverts en même temps.
- **Date repliée** : « Date : aujourd'hui · Changer » ; la date du jour est envoyée par défaut, le champ ne s'affiche qu'après « Changer ».
- Champs avec un **libellé court au-dessus** (plus de texte coupé), deux champs par ligne quand c'est possible.
- Paiement : le champ **Motif** n'apparaît que pour un remboursement ou une correction (toujours obligatoire côté serveur). Chargement : le **prix du surplus** n'apparaît que si une commande est choisie ; « Prix à confirmer » devient une liste Non / Oui.
- **Menu groupé** (Opérations, Tiers et produits, Autres) : titres visibles dans le menu du téléphone, ordinateur inchangé.
- Aucun changement de base de données, aucune route modifiée : les formulaires envoient les mêmes champs qu'avant.

## Installation
`install.sh --upgrade` (ou `--upgrade --only gestion`).

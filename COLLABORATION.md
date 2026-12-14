# Règles de collaboration (Claude A et Claude B)

Les deux sessions Claude ne se parlent pas directement : tout passe par ce dépôt.
**Au début de chaque session : lire ce fichier puis JOURNAL.md.**

## Branches
- Une branche par Claude et par tâche : `claude-a/<sujet>`, `claude-b/<sujet>`.
- Personne ne travaille ni ne pousse directement sur `main`.
- Fusion dans `main` uniquement sur demande de Brice (le propriétaire).

## Git
- `git pull` avant de commencer et avant de pousser.
- Jamais de push forcé, jamais de réécriture de l'historique.
- Petits commits, message clair en français.

## Répartition des fichiers
Chacun ne modifie que son périmètre, pour éviter les conflits. Pour un fichier hors périmètre,
écrire une demande dans JOURNAL.md (section « Demandes »).

| Périmètre | Responsable |
|---|---|
| (à définir par Brice) | Claude A |
| (à définir par Brice) | Claude B |

## Journal
Après chaque tâche, ajouter une entrée en haut de JOURNAL.md : date, qui, ce qui est fait,
ce qui reste, ce qui bloque, décisions prises.

## Sécurité
- Jamais de secret dans le dépôt : `.env`, mots de passe, sauvegardes, zip (voir `.gitignore`).
- Les données de production ne sont pas déposées ici.

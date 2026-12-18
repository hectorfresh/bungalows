# Journal de bord individuel

**Nom et prénom :** Johny Olivier
**Numéro étudiant :** ETU4282
**Binôme avec :** Hector (ETU4275)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 12h59 | 1 | Contrôle de disponibilité R2 (`src/Disponibilite.php`) : une requête SQL réservations + fermetures, paramètre d'ignorée | `f579d59` | Arrivée le jour d'un départ acceptée, Rasoa occupé, fermeture Vanille (dans les 17/17 du niveau 1) | Bornes strictes `<` : le jour du départ n'est pas une nuit |
| 2 | | | | | | |
| 3 | | | | | | |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `b198a3f` | La route ne doit tester la disponibilité que si la validation passe, sinon les refus se mélangent | Vérifié en HTTP : date invalide seule, occupant refusé ensuite |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | |
| 2 | `niveau-2` | |
| 3 | `niveau-3` | |

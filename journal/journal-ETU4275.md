# Journal de bord individuel

**Nom et prénom :** Hector (compte hectorfresh)
**Numéro étudiant :** ETU4275
**Binôme avec :** Johny Olivier (ETU4282)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 11h42 | 1 | Validation R1/R3/R4 (`src/Validation.php`) | `f1ced5e` | 8 cas du niveau 1 (capacité, adulte, dates, durée) | Testé en CLI standalone, 8/8 |
| 2 | 18/12 13h00 | 1 | Route `POST /devis` : bungalow inexistant, validation puis disponibilité (`public/index.php`) + garde-fou enfants négatifs | `b198a3f` | 15 jeux d'essai du TP + 2 cas en plus (17/17 en CLI) et 4 cas en HTTP | L'indisponibilité n'est testée que si la demande est valide |
| 3 | | | | | | |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `f579d59` | Regrouper les conflits réservations + fermetures en une seule requête SQL, comme demandé au niveau 1 | Fait avant la route `b198a3f`, vérifié par les cas fermeture et Rasoa |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | |
| 2 | `niveau-2` | |
| 3 | `niveau-3` | |

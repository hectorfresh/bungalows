# Journal de bord individuel

**Nom et prénom :** RASOAMANANA Aro Mahefa Mamonjisoa
**Numéro étudiant :** ETU4275
**Binôme avec :** AINAMBININA Johny Olivier (ETU4282)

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
| 3 | 18/12 13h16 | 2 | Saisons, week-end et séjour minimal (`src/Saisons.php`) : coefficients par nuit, prix de nuit en entiers, minimum 5/3/1 | `08cff4d` | 12 bornes de saisons, prix du jeudi/vendredi/16 juillet, exemples E et H (dans les 77/77 du niveau 2) | Haute saison à cheval sur le nouvel an comparée en `MM-JJ` |
| 4 | 18/12 13h53 | 3 | Annulation R13/R14 (`src/Annulation.php`, route `/annuler/@id`) + table de décision dans `NOTES.md` écrite avant le code | `fe97ecc` | Cas Rakoto et haute saison août du TP revérifiés sur la page : annulation 0 %, déjà annulée, inconnue, séjour terminé | Seule la nuit d'arrivée compte pour doubler les seuils |
| 5 | 18/12 14h18 | Bonus | Prochaine arrivée libre (bonus A, `src/ProchaineArrivee.php` + section sur la page) | `59c3266` | Sur la page : Ylang 4 nuits dès le 10/01 → 16/01, Vanille 3 nuits dès le 27/02 → 08/03, « aucune » dans l'horizon testée | Recherche jour par jour, horizon d'un an |
| 6 | 18/12, après 14h26 | Doc | Rédaction de `NOTES.md` : répartition, architecture, 10 cas limites, réponses Q3–Q7 et bonus, bogue | `c676093` | Relecture des chiffres et des cas du TP (exemples A–H, question 5) | Le bogue du 20–23 décembre : l'attendu du test était faux, pas le code |
| 7 | | | | | | |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `f579d59` | Regrouper les conflits réservations + fermetures en une seule requête SQL, comme demandé au niveau 1 | Fait avant la route `b198a3f`, vérifié par les cas fermeture et Rasoa |
| 2 | `467c2bf` | Fidélité inapplicable dès qu'une nuit est de haute saison (exemple E), mais seulement écartée si la longue durée est plus forte (exemple C) | Vérifié sur les exemples C, D, D2, E et G : 77/77 |
| 3 | `afee693` | Le `BEGIN IMMEDIATE` doit partir avant le contrôle de disponibilité et la transaction doit se fermer même en refus | Vérifié par `concurrence.php` et par le doublon refusé sur la page |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `92156f1` |
| 2 | `niveau-2` | `bbee785` |
| 3 | `niveau-3` | `ec31333` |

# Journal de bord individuel

**Nom et prénom :** AINAMBININA Johny Olivier
**Numéro étudiant :** ETU4282
**Binôme avec :** RASOAMANANA Aro Mahefa Mamonjisoa (ETU4275)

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
| 2 | 18/12 13h24 | 2 | Remises, taxe, acompte et devis complet (`src/Tarification.php`, route `/devis`) | `467c2bf` | Exemples A à H du TP au franc près, fidélité D/D2, acompte entier de G (77/77), cas HTTP devis et refus | Ordre respecté : nuits, sous-total, remise la plus forte, net, taxe, acompte |
| 3 | 18/12 13h55 | 3 | Réservation sûre R15 (`src/Reservation.php` en `BEGIN IMMEDIATE`, route `/reserver`) + script `concurrence.php` | `afee693` | Sur la page : devis, réservation, doublon refusé, annulation puis re-réservation acceptée ; août net 1 458 000 / versé 438 000 ; concurrence (a) 2 conflits, (b) refusée | `cree_le` = date simulée du formulaire, acompte enregistré comme versé |
| 4 | 18/12 14h26 | Bonus | Déclencheur anti-chevauchement (bonus B, `bonus-declencheur.sql`) | `2c75f72` | INSERT directs : 1er accepté, chevauchement refusé (`CHEVAUCHEMENT`), arrivée le jour du départ acceptée | La base refuse même hors application |
| 5 | 18/12, après 14h26 | Doc | Captures d'écran de la page : devis, refus, réservation, annulation (`captures/`) | `ce4720f` | Pages relues une par une après génération depuis le serveur local | Vérifier que chaque capture montre bien son état |
| 6 | | | | | | |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `b198a3f` | La route ne doit tester la disponibilité que si la validation passe, sinon les refus se mélangent | Vérifié en HTTP : date invalide seule, occupant refusé ensuite |
| 2 | `08cff4d` | Le séjour du 20 au 23 décembre fait 3 nuits de haute saison : minimum 3, donc accepté, pas un refus | Attendu de test corrigé de mon côté, aucun changement de code nécessaire |
| 3 | `fe97ecc` | Annuler à la date du départ doit être refusé avant tout calcul de pénalité | Vérifié sur la page : août annulé à 70 %, reste dû 582 600 |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `92156f1` |
| 2 | `niveau-2` | `bbee785` |
| 3 | `niveau-3` | `ec31333` |

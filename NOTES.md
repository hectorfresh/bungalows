# Notes du binôme

**Binôme :**RASOAMANANA Aro Mahefa Mamonjisoa, compte `hectorfresh` (A, ETU4275) et Johny Olivier (B, ETU4282)
**Groupe / classe :** L3, semestre 5

## Répartition du travail

| Niveau | Personne A (RASOAMANANA Aro Mahefa Mamonjisoa) | Personne B (Johny) |
|---|---|---|
| 1 | Validation R1/R3/R4, route `POST /devis` | Disponibilité R2 (`Disponibilite`) |
| 2 | Saisons, week-end, séjour minimal R5–R7 (`Saisons`) | Remises, taxe, acompte R8–R12 (`Tarification`) |
| 3 | Annulation R13/R14 (`Annulation`, table de décision ci-dessous) | Réservation sûre R15 (`Reservation`, `concurrence.php`) |
| Bonus | Prochaine arrivée libre (`ProchaineArrivee`, section sur la page) | Déclencheur anti-chevauchement (`bonus-declencheur.sql`) |
| Documentation | Notes du binôme (ce fichier) | Captures d'écran de la page |

Chaque niveau a été relu par l'autre membre (relectures croisées dans les journaux individuels).

## Architecture choisie

Routes courtes dans `public/index.php` (`GET /` + bonus A, `POST /devis`, `POST /reserver`, `POST /annuler/@id`) ; toute la logique dans `src/` :

- `Validation` : demande valide ou non (R1, R3, R4), refus cumulés sauf date invalide (seule).
- `Disponibilite` : conflit réservations `CONFIRMEE` + fermetures, une requête SQL paramétrée, réservation ignorable.
- `Saisons` : coefficient par nuit (R5), prix de nuit saison × week-end en entiers (R6), séjour minimal (R7).
- `Tarification` : séjours terminés et fidélité (R9), meilleure remise sans cumul (R8, R10), taxe plafonnée (R11), acompte (R12), devis complet.
- `Annulation` : pourcentage selon les jours avant l'arrivée, seuils doublés si l'arrivée est en haute saison (R13, R14).
- `Reservation` : contrôles + disponibilité + insertion dans une transaction `BEGIN IMMEDIATE` (R15).
- `ProchaineArrivee` : première arrivée libre dans un horizon d'un an (bonus A).
- `Base` et `Dates` : fournis au départ (connexion SQLite ; dates `AAAA-MM-JJ`, nuits = arrivée incluse → départ exclu).

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R1, R2 | Départ le jour J et arrivée le jour J (Rakoto → Rasoa le 14/01) | Pas un chevauchement : bornes strictes `<`, le jour du départ n'est pas une nuit | Devis web du 16/01 accepté, du 14/01 refusé |
| 2 | R1 | Date impossible saisie en requête fabriquée (30 février) | Refus « date invalide » seul, aucun autre contrôle derrière | `curl` sur `/devis` : seul ce refus s'affiche |
| 3 | R3 | Nombre impair d'enfants (2 adultes + 5 enfants à Vanille) | Places = adultes + `ceil(enfants/2)` en entiers : 5 > 4, refus ; avec 4 enfants, accepté | Page devis, cas du TP niveau 1 |
| 4 | R5, R6 | Nuit de haute saison tombant un vendredi (16/07) | Les deux majorations se multiplient : 180 000 × 150 % × 120 % = 324 000 | Exemple du TP + exemple E sur la page |
| 5 | R7, R9 | La fidélité est de 8 % mais le séjour contient une nuit de haute saison (ex. E), ou la longue durée (10 %) dépasse la fidélité (ex. C) | Haute saison ⇒ fidélité **inapplicable** (0 %) ; sinon la plus forte remise seule s'applique, jamais les deux | Exemples C, D, E au franc près (page + calculs) |
| 6 | R11 | Long séjour de 14 nuits (exemple F) | Taxe plafonnée aux 7 premières nuits : 2 × 7 × 2 000 = 28 000 Ar | Devis de l'exemple F |
| 7 | R12 | Arrivée dans moins de 7 jours à la date du jour (exemple G, jour simulé 26/02) | Acompte = net entier, pas 30 % | Devis de l'exemple G |
| 8 | R14 | Arrivées les 14 et 15 juillet annulées 13 jours avant (question 5) | 30 % (moyenne) contre 70 % (haute, seuils doublés) : seule la nuit d'arrivée compte | Calculs des deux cas + annulation août sur la page |
| 9 | R15 | Deux demandes simultanées sur la même période | La seconde transaction `BEGIN IMMEDIATE` attend/refuse : une seule réservation passe | `concurrence.php` : 2 conflits sans verrou, 1 seul avec |
| 10 | Bonus B | `INSERT` direct chevauchant, hors application | Le déclencheur SQL refuse avec `CHEVAUCHEMENT` ; les arrivées le jour d'un départ restent acceptées | Deux `INSERT` directs sur base de démo |

## Table de décision de l'annulation

Pénalité en % du net (R13). La haute saison ne dépend que de la **nuit d'arrivée** (R14) :
si elle est de haute saison, les seuils de jours sont doublés.

| Jours avant l'arrivée | Hors haute saison | Haute saison (arrivée en haute saison) |
|---|---|---|
| 14 ou plus (28 ou plus) | 0 % | 0 % |
| 7 à 13 (14 à 27) | 30 % | 30 % |
| 2 à 6 (4 à 13) | 70 % | 70 % |
| 0 ou 1 (0 à 3), ou arrivée dépassée | 100 % | 100 % |

Arrondie à l'ariary le plus proche. `remboursement = max(0, versé − pénalité)`, `reste dû = max(0, pénalité − versé)`.

## Réponses aux questions

1. Tableau de chevauchement :
   | Période 1 | Période 2 | Chevauchement ? |
   |---|---|---|
   | 10 → 14 janvier | 14 → 16 janvier | Non |
   | 10 → 14 janvier | 13 → 15 janvier | Oui |
   | 10 → 20 janvier | 12 → 13 janvier | Oui |
   | 10 → 12 janvier | 10 → 12 janvier | Oui |

   Condition unique : `a1 < d2 ET a2 < d1`.
   Avec `<` strict, un départ le jour J et une arrivée le jour J ne se chevauchent pas.
2. 
 Une nuit d'hôtel va du soir au lendemain matin : le client qui part le 14 libère le bungalow le matin, le suivant arrive l'après-midi du 14. Exemple : dans les données de démo, Rakoto quitte Ylang le 14 janvier et Rasoa y arrive le 14 janvier — aucun conflit.
3. **Non cumulable ≠ inapplicable.** Dans l'exemple C, la fidélité (8 %) *existe*, mais on ne garde que la plus forte des deux remises, la longue durée (10 %) : c'est le non-cumul (R10). Dans l'exemple E, la fidélité ne peut même pas naître : dès qu'une nuit est de haute saison, son pourcentage vaut 0 dès le départ (R9). Résultat identique ici (aucune remise), mais pour deux raisons différentes — et si le séjour E avait duré 7 nuits, la longue durée se serait appliquée dans les deux lectures.
4. **Taxe plafonnée.** La taxe se paie sur les 7 premières nuits seulement (R11) : pour 14 nuits à 2 adultes, 2 × 7 × 2 000 = 28 000 Ar, pas 56 000.
5. **Arrivée du 14 ou du 15 juillet, annulée 13 jours avant.** Le 14 juillet est en moyenne saison : les seuils normaux s'appliquent, 13 jours tombe dans le palier 7–13 → 30 %. Le 15 juillet est la première nuit de haute saison : les seuils sont doublés (R14), 13 jours tombe dans le palier 4–13 → 70 %. Seule la nuit d'arrivée décide.
6. **Pourquoi pas `DELETE` ?** On perdrait au minimum : (a) la trace financière de l'annulation — date d'annulation, pénalité calculée, remboursement ou reste dû, indispensables en cas de contestation du client ; (b) l'historique du séjour — qui avait réservé quoi et quand (`cree_le`), utile pour les relances et pour prouver qu'un remboursement a été calculé sur un acompte bien versé. La ligne passe donc en `ANNULEE` et ne bloque plus le bungalow.
7. **La course entre vérification et insertion.**
   ```
   Client 1 : vérifie ------> libre      Client 2 : vérifie ------> libre
   Client 1 : insère + COMMIT
   Client 2 : insère (doublon !) + COMMIT
   ```
   Sans verrou, les deux contrôles passent avant les deux insertions. Avec `BEGIN IMMEDIATE`, le premier client prend le verrou d'écriture dès le début de sa transaction : le `BEGIN IMMEDIATE` du second échoue (base verrouillée) tant que le premier n'a pas `COMMIT`/`ROLLBACK` ; quand il reprend, sa disponibilité est revérifiée dans sa propre transaction et voit le séjour du premier. Un seul des deux peut donc passer.
8. **Question bonus : le déclencheur rend-il `BEGIN IMMEDIATE` inutile ?** Non, ils se complètent. Le déclencheur est un garde-fou de dernier ressort : il bloque un `INSERT` chevauchant même écrit à la main, mais il ne couvre ni les `UPDATE` de dates, ni les fermetures, ni les autres règles (capacité, séjour minimal, comptage de fidélité lu avant l'insertion). La transaction, elle, rend atomiques la lecture des disponibilités et du compteur de fidélité, l'insertion et le calcul du devis. On garde donc les deux : la transaction pour la cohérence métier, le déclencheur pour la défense en profondeur.

## Bogue le plus instructif

Symptôme : notre test du séjour minimal du 20 au 23 décembre échouait — minimum calculé 3, attendu 1 dans le test.
Cause : j'avais oublié que la haute saison commence le 15 décembre ; les nuits des 20, 21 et 22 décembre sont donc de haute saison, minimum 3.
Correction : relu le tableau des saisons (R5), corrigé l'attendu du test — le code avait raison, et le séjour de 3 nuits est bien accepté comme dans le TP. Leçon : un test qui échoue ne désigne pas toujours le code fautif.

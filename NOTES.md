# Notes du binôme

**Binôme :** Prénom NOM (A) et Prénom NOM (B)
**Groupe / classe :**

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | | |
| 2 | | |
| 3 | | |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | | | | |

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
## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.

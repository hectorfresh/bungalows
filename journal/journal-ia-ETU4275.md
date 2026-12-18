# Journal d'usage de l'IA individuel

**Nom et prénom :** RASOAMANANA Aro Mahefa Mamonjisoa
**Numéro étudiant :** ETU4275
**Binôme avec :** AINAMBININA Johny Olivier (ETU4282)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 18/12, avant 13h00 | Assistant IA (OpenCode) | Enchaîner validation et disponibilité dans la route `/devis` sans mélanger les refus | Gardée, après vérification | Relu l'ordre des refus (date invalide seule, dispo seulement si valide), ajouté le rejet du bungalow inexistant et des enfants négatifs, commit sous mon compte | 15 jeux d'essai du TP + 2 cas (17/17), 4 cas en HTTP réel | `b198a3f` |
| 2 | 18/12, avant 13h00 | Assistant IA (OpenCode) | Relecture de la disponibilité de Johny : une seule requête SQL pour réservations et fermetures | Modifiée | Regroupé le comptage avec `UNION ALL`, vérifié les bornes `[arrivée, départ)` sur Rasoa et la fermeture Vanille | Cas limites du tableau de chevauchement, fermeture du 1er au 8 mars | `b198a3f` |
| 3 | 18/12, avant 13h16 | Assistant IA (OpenCode) | Bornes de saisons dont celle à cheval sur le nouvel an, et arrondi du prix de nuit sans `float` | Gardée, après tests | Comparaisons en `MM-JJ` sur le texte de la nuit, arrondi en entiers (`intdiv(... + 5000, 10000)`) | 12 dates bornes des 3 saisons, prix du 16 juillet en haute saison + week-end | `08cff4d` |
| 4 | 18/12, avant 13h53 | Assistant IA (OpenCode) | Table de décision avant le code, paliers doublés seulement si la nuit d'arrivée est de haute saison, ordre des refus d'annulation | Gardée, après vérification sur la page | Écrit la table dans `NOTES.md`, distingué inconnue / déjà annulée / séjour terminé dans la route | Cas Rakoto (0 % et 70 %) et août haute saison (70 % puis 100 %) rejoués sur la page | `fe97ecc` |
| 5 | 18/12, avant 14h18 | Assistant IA (OpenCode) | Recherche de la première arrivée libre dans un horizon d'un an, section de page avec paramètres | Gardée, après tests sur la page | Recherche jour par jour via la disponibilité existante ; cas « aucune » testé avec un bungalow bloqué un an | Ylang → 16/01, Vanille → 08/03 (fermeture), bungalow inexistant | `59c3266` |
| 6 | 18/12, après 14h26 | Assistant IA (OpenCode) | Rédaction des cas limites et des réponses Q3–Q7, argument déclencheur contre transaction | Gardée, après relecture | Distingué non-cumulable et inapplicable avec les exemples C et E, gardé le bogue de notre propre test du 20–23 décembre | Chiffres revérifiés sur les exemples A–H du TP | `c676093` |
| 7 | | | | | | | |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : la disponibilité comptait réservations et fermetures en deux requêtes ; repéré en relisant le travail demandé du niveau 1, regroupé en une seule requête.
2. Une chose comprise grâce à elle : l'ordre des refus — une date invalide s'affiche seule, et l'indisponibilité n'est testée que si la demande est valide.
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : R15, le `BEGIN IMMEDIATE` part avant le contrôle de disponibilité pour que vérification et insertion soient inséparables — et le déclencheur du bonus B ne le remplace pas, il le complète.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.

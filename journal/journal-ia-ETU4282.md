# Journal d'usage de l'IA individuel

**Nom et prénom :** AINAMBININA Johny Olivier
**Numéro étudiant :** ETU4282
**Binôme avec :** RASOAMANANA Aro Mahefa Mamonjisoa (ETU4275)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 18/12, avant 12h59 | Assistant IA (OpenCode) | Comptage des conflits réservations + fermetures en une requête SQL avec les bonnes bornes | Modifiée | Choix des `<` stricts après le tableau du TP (départ le jour J = libre), paramètre d'ignorée vérifié sur la réservation de Rasoa, commit sous mon compte | Base mémoire avec `seed.sql` : occupé, libre le jour d'un départ, fermeture bloquante | `f579d59` |
| 2 | 18/12, avant 13h00 | Assistant IA (OpenCode) | Tester la route `/devis` en HTTP, y compris la date impossible du 30 février en `curl` | Gardée | Relancé les cas acceptable / occupé / inexistant et noté l'ordre des refus avant de valider la route deRASOAMANANA Aro Mahefa Mamonjisoa| 4 réponses HTTP vérifiées sur le serveur local | `b198a3f` |
| 3 | 18/12, avant 13h24 | Assistant IA (OpenCode) | Remise la plus forte sans cumul (égalité = longue durée), fidélité comptée en base, acompte au millier supérieur et entier si arrivée dans moins de 7 jours | Gardée, après tests | Distingué « inapplicable » (haute saison, exemple E) et « écartée » (exemple C), courriel normalisé en SQL, taxe plafonnée à 7 nuits | Exemples A à H du TP au franc près, cas HTTP D et double refus minimal + occupé | `467c2bf` |
| 4 | 18/12, avant 13h55 | Assistant IA (OpenCode) | Transaction `BEGIN IMMEDIATE` fermée dans tous les cas et preuve à deux connexions (sans verrou contre avec verrou) | Gardée, après tests sur la page | Refus « concurrent » transformé en message clair quand la base est verrouillée, `ROLLBACK` seulement si la transaction a démarré | `concurrence.php` : 2 conflits sans verrou, 1 seul avec ; enchaînement web devis → réservation → doublon refusé → annulation → re-réservation | `afee693` |
| 5 | 18/12, avant 14h26 | Assistant IA (OpenCode) | Déclencheur SQLite qui refuse un INSERT chevauchant avec `CHEVAUCHEMENT`, mêmes bornes que la disponibilité | Gardée, après INSERT directs | Vérifié que l'arrivée le jour d'un départ reste acceptée ; gardé le fichier séparé, à charger dans la base, plutôt que de modifier le schéma fourni | Base de démo : accepté, refusé avec le message exact, accepté au jour J | `2c75f72` |
| 6 | 18/12, après 14h26 | Assistant IA (OpenCode) | Générer les captures des états devis, refus, réservation, annulation depuis les pages réelles | Gardée, après relecture visuelle | Relu chaque image : devis A complet, refus occupé, message « enregistrée », ligne annulée avec pénalité | 4 fichiers PNG dans `captures/` | `ce4720f` |
| 7 | | | | | | | |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : risque de fermer les bornes avec `<=`, ce qui aurait bloqué une arrivée le jour d'un départ ; repéré grâce au tableau de chevauchement du TP et corrigé en `<` strict.
2. Une chose comprise grâce à elle : une fermeture se teste exactement comme une réservation, avec les mêmes bornes `[début, fin)` ; et un déclencheur SQL peut défendre la base même quand l'application ne passe pas.
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : R2, deux séjours qui se touchent le jour J ne se chevauchent pas — et R15, sans verrou entre le contrôle et l'insertion, deux clients peuvent tous les deux « voir libre ».

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.

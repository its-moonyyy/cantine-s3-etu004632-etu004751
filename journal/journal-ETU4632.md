# Journal de travail : ETU4632

> Copiez ce fichier dans `journal/` sous le nom `journal-ETU4632.md` (avec votre numéro d'étudiant), puis remplissez-le au fil du travail.

- **Nom et prénom** : RABARIJAONA Andrianjo Fanaja
- **Numéro d'étudiant** : ETU4632
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/its-moonyyy/cantine-s3-etu004632-etu004751
- **Binôme** : RAKOTOMALALA Itso Miriaka (ETU4751)

## Journal des tâches

Une ligne par tâche (ou par correction importante).

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 | T1 : relecture code T1 | 5c2ef218 | T1 (affichage/POST) | relecture de code , ok |
| 2026-12-18 | T2 : relecture R1/R2 | 4d4cc7d | N1-01 à N1-14 (relecture) | relecture de code , ok |
| 2026-12-18 | T3 : R3 délai / R4 disponibilité | cff9543f | N1-15 à N1-24 | implementation succes |
| 2026-12-18 | T4 : tests niveau 1 + notes/journaux | 216ab021 | N1-01 à N1-24 vérifiés (tous OK) | test de code du niveau 1 |
| 2026-12-18 | T5 : calcul du montant R5/R6/R7 | cd5a6cd, 7620060 | N2-01 à N2-09 testés via POST (9/9 OK) | A a relu le calcul ; montants conformes |
| 2026-12-18 | T6 : relecture R8 | edb5d47 | N2-10 à N2-19 testés via POST (10/10 OK) | B a relu le code R8 de A ; OK |
| 2026-12-18 | T7 : tests niveau 2 et réponses N2 | 75d68d0 | N2-01 à N2-19 testés via POST sur copie isolée (19/19 OK) | Relecture et test croisé du niveau 2 |

## Difficultés rencontrées

(Un problème, la cause trouvée, la solution.)

- Vérifier la disponibilité jour par jour. Il fallait additionner les couverts des réservations confirmées pour chaque jour demandé et ignorer les réservations annulées. La vérification des cas N1-15 à N1-24 a permis de confirmer le comportement.
- Calculer le montant et l’arrondi sans nombres à virgule. Il fallait appliquer majoration et remise dans le bon ordre, puis arrondir à la centaine supérieure. Les cas N2-01 à N2-09 ont permis de vérifier les résultats.

## Apprentissages

(Deux ou trois phrases : une notion maintenant comprise, une erreur à ne plus faire.)

- j'ai appris a travaille en equipe sur git et de ne pas modifier les memes fichiers pour ne pas avoir de conflit

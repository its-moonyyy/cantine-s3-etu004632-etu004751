# Journal de travail : ETU4751

> Copiez ce fichier dans `journal/` sous le nom `journal-ETU4751.md` (avec votre numéro d'étudiant), puis remplissez-le au fil du travail.

- **Nom et prénom** : RAKOTOMALALA Itso Hasiniavo Miriaka
- **Numéro d'étudiant** : ETU4751
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/its-moonyyy/cantine-s3-etu004632-etu004751.git
- **Binôme** : RABARIJAONA Andrianjo Fanaja (ETU4632)

## Journal des tâches

Une ligne par tâche (ou par correction importante).

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 | T1 : route POST /reserver | e735144f | Affichage page / POST répond | Relecture B (commit 5c2ef21) |
| 2026-12-18 | T2 : validation R1/R2 | 4d4cc7d | N1-01 à N1-14 (R1/R2) | B (ETU4632) a relu ; OK |
| 2026-12-18 | T3 : R3 délai / R4 disponibilité | cff9543 | N1-15 à N1-24 | A relit le code de B |
| 2026-12-18 | T4 : tests niveau 1 + notes/journaux | 216ab02 | N1-01 à N1-24 vérifiés (tous OK) | A teste B / B teste A |
| 2026-12-18 | T5 : relecture calcul R5/R6/R7 | cd5a6cd | N2-01 à N2-09 testés via POST (tous OK) | Calcul relu, montants conformes |
| 2026-12-18 | T6 : route d’annulation R8 | edb5d47 | N2-10 à N2-19 testés via POST (10/10 OK) | B (ETU4632) a relu R8 ; tests conformes |
| 2026-12-18 | T7 : tests du niveau 2 | 75d68d0 | N2-01 à N2-19 (19/19 OK) | Tests croisés du niveau 2, résultats conformes |

## Difficultes rencontrees

- Les dates impossibles sont difficiles a reperer
- Les regles de remboursement changent selon le nombre de jours
- J'ai teste les limites : 2, 3, 6 et 7 jours
- J'ai reinitialise la base pour rejouer chaque test

## Apprentissages

- Le serveur doit verifier toutes les saisies
- `trim` enleve les espaces du nom
- `DateTime` aide a verifier les dates et les ecarts
- `intdiv` garde les montants en Ariary entiers
- Une requete preparee sert a lire et modifier la base

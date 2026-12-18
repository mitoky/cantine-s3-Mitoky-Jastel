# Journal de travail : ETU4669

- **Nom et prénom** : RANDRIAMIHARISOA Mitoky
- **Numéro d'étudiant** : ETU4669
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/mitoky/cantine-s3-Mitoky-Jastel.git
- **Binôme** : RAZANAKOLONA Jastel Mika Kevin (ETU5043)

## Journal des tâches

Une ligne par tâche (ou par correction importante).

| Date       | Tâche                                                                                                      | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
| ---------- | ---------------------------------------------------------------------------------------------------------- | -------------- | ------------------------------- | ---------------------------------------- |
| 2026-12-18 | T1 : route `POST /reserver`, lecture du formulaire, enregistrement avec `montant = 0`, message de résultat | d3fe63f        | N1-09, N1-14                    | Kevin                                    |
| 2026-12-18 | T2 : R1 et R2, validation des saisies et des dates, fichier `src/ValidationSaisie.php`                     | d3fe63f        | N1-01 à N1-14                   | Kevin                                    |
|            | T4 : jeux d'essai du niveau 1 sur le code de B (R3 et R4), réponses aux questions                          |                | N1-15 à N1-24                   |                                          |
| 2026-12-18 | T6 : route `POST /annuler/@id` et règle R8, fichier `src/Annulation.php`                                   | d38b9cc        | N2-10 à N2-19                   | Kevin                                    |
|            | T7 : jeux d'essai du niveau 2 sur le code de B (R5, R6, R7), réponses aux questions                        |                | N2-01 à N2-09                   |                                          |
|            | T8 : journaux, étiquette `niveau-2`, vérification du dépôt en ligne                                        |                |                                 |                                          |

## Difficultés rencontrées

- **Erreur 500 sur la validation du nom.** La page affichait « 500 Internal Server Error » dès le premier essai (N1-01). Cause : `mb_strlen` n'existe pas sans l'extension `mbstring`. Solution : `preg_match('/^.{1,40}$/su', $nom)`, qui compte aussi les lettres accentuées.

## Apprentissages

J'ai compris que `createFromFormat` accepte `2026-02-30` et le change en `2026-03-02` : il faut comparer la date reformatée avec le texte saisi. J'ai compris aussi qu'une annulation change le statut au lieu de supprimer la ligne, pour garder le montant et les dates. Une erreur à ne plus faire : ne pas lancer les jeux d'essai, car c'est eux qui ont montré le plantage.
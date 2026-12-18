# Journal de travail : ETU5043

- **Nom et prénom** : RAZANAKOLONA Jastel Mika Kevin
- **Numéro d'étudiant** : ETU5043
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/mitoky/cantine-s3-Mitoky-Jastel.git
- **Binôme** : RANDRIAMIHARISOA Mitoky (ETU4669)

## Journal des tâches

Une ligne par tâche (ou par correction importante).

| Date       | Tâche                                                                                           | Hash du commit | Jeux d'essai vérifiés (numéros)                                      | Relecture croisée (qui a relu, remarque) |
| ---------- | ----------------------------------------------------------------------------------------------- | -------------- | -------------------------------------------------------------------- | ---------------------------------------- |
| 2026-12-18 | Clone du dépôt, `composer install`, `php bin/init-db.php`, page affichée                        | HASH           | Page d'accueil affichée                                              |                                          |
| 2026-12-18 | T3 : R3 (délai de 2 jours) et R4 (disponibilité jour par jour), fichier `src/Disponibilite.php` | 31487ab        | N1-15, N1-16, N1-17, N1-18, N1-19, N1-20, N1-21, N1-22, N1-23, N1-24 | À relire par Mitoky                      |
| 2026-12-18 | T3 (correction) :  branchement de R3 et R4 dans `index.php`                                     | 381b4e8        | N1-15 à N1-24                                                        | À relire par Mitoky                      |
| 2026-12-18 | T5 : calcul du montant (R5, R6, R7), fichier `src/Tarification.php`, enregistrement et message  | HASH           | N2-01 à N2-09                                                        | À relire par Mitoky                      |

## Difficultés rencontrées


- **Test des refus seulement.** Au début, j'avais testé seulement des refus, qui passent aussi si le code refuse tout. Solution : tester aussi les cas acceptés (N1-17, N1-18, N1-20, N1-22, N1-24).

## Apprentissages

J'ai compris que la disponibilite se verifie jour par jour, avec seulement les réservations confirmées. J'ai compris aussi l'ordre de calcul du prix : base, majoration, remise, puis arrondi. Une erreur à ne plus faire : tester seulement les refus et oublier les cas acceptés.

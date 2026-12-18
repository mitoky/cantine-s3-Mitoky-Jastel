# Journal IA : ETU4669

> Copiez ce fichier dans `journal/` sous le nom `journal-ia-ETU<numéro>.md`.
> L'IA est autorisée **à condition d'être déclarée ici**. Un usage non déclaré est sanctionné par une note négative.
> Aucun usage d'IA ? Écrivez « Aucun usage d'IA » dans la section ci-dessous et gardez le fichier.

- **Nom et prénom** : RANDRIAMIHARISOA Mitoky
- **Numéro d'étudiant** : ETU4669

## Usages de l'IA

Une ligne par demande.

| N°  | Date       | Outil  | Demande (résumé)                                            | Réponse : gardée, modifiée ou rejetée (pourquoi)                                                              | Vérification faite                                                                    | Hash du commit |
| --- | ---------- | ------ | ----------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------- | -------------- |
| 1   | 2026-12-18 | Claude | écriture de contrôle R1 (nom, couverts, menu)               | **Modifiée.** Elle utilisait `mb_strlen`, qui plante chez moi (erreur 500). J'ai mis `preg_match` à la place. | N1-01 à N1-08 refusés avec « R1 », N1-09 accepté                                      | d3fe63f        |
| 2   | 2026-12-18 | Claude | écriture de  contrôle R2 (dates)                            | **Gardée.** Même méthode que `NOTES.md` : `createFromFormat` puis comparaison avec le texte saisi.            | N1-10 à N1-13 refusés avec « R2 », N1-14 accepté                                      | d3fe63f        |
| 3   | 2026-12-18 | Claude | Branchement R1 et R2 dans `POST /reserver`                  | **Gardée.** Les contrôles sont dans `ValidationSaisie.php`, ça garde `index.php` court.                       | Un refus n'ajoute aucune ligne ; N1-09 et N1-14 ajoutent une ligne avec `montant = 0` | d3fe63f        |
| 4   | 2026-12-18 | Claude | Création de la route `POST /annuler/@id`                    | **Gardée.** Elle appelle `Annulation::annuler()` et réaffiche la page avec le message.                        | N2-10 à N2-19 testés, le nombre de lignes de la table ne change jamais                | d38b9cc        |
| 5   | 2026-12-18 | Claude | écriture de la règle R8 (paliers de remboursement et refus) | **Gardée.** Paliers `>= 7` et `>= 3`, `intdiv` pour le remboursement, `UPDATE` au lieu de supprimer la ligne. | Cas limites : 8 et 7 jours, 3 et 2 jours (N2-10, 11, 13, 15) ; refus N2-17 à N2-19    | d38b9cc        |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : le contrôle du nom (n° 1). La page affichait une erreur 500 dès le premier essai, à cause de `mb_strlen`. Je ne l'aurais pas vu sans lancer les jeux d'essai.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : la validation d'une date (R2). `createFromFormat` transforme `2026-02-30` en `2026-03-02`, donc je compare la date reformatée avec le texte saisi : si elles sont différentes, la date n'existe pas.
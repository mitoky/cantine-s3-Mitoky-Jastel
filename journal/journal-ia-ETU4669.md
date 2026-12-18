# Journal IA : ETU4669

> Copiez ce fichier dans `journal/` sous le nom `journal-ia-ETU<numéro>.md`.
> L'IA est autorisée **à condition d'être déclarée ici**. Un usage non déclaré est sanctionné par une note négative.
> Aucun usage d'IA ? Écrivez « Aucun usage d'IA » dans la section ci-dessous et gardez le fichier.

- **Nom et prénom** : RANDRIAMIHARISOA Mitoky
- **Numéro d'étudiant** : ETU4669

## Usages de l'IA

Une ligne par demande.

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | Claude | T2 / R1 : écrire le contrôle du nom (1 à 40 caractères après `trim`), des couverts (entier de 1 à 50) et du menu (existe dans la table `menus`) | **Modifiée.** La première version utilisait `mb_strlen`, qui plante (erreur 500, « undefined function ») sur un PHP sans l'extension `mbstring`. Je l'ai remplacée par `preg_match('/^.{1,40}$/su', $nom)`, qui compte aussi les lettres accentuées. Pour les couverts, j'ai gardé une expression régulière de chiffres seulement (`/^[0-9]{1,3}$/`) puis la borne 1 à 50, ce qui refuse `abc` et `12,5`. Le menu est cherché avec une requête préparée. | Jeux d'essai N1-01 à N1-08 : tous refusés avec un message qui commence par « R1 » et aucune ligne ajoutée dans la table. N1-09 (50 couverts) : accepté. | à compléter après le commit |
| 2 | 2026-12-18 | Claude | T2 / R2 : valider les deux dates (format AAAA-MM-JJ, date qui existe, fin pas avant début, 5 jours au plus) | **Gardée.** La méthode est la même que dans l'aide-mémoire de `NOTES.md` : `DateTime::createFromFormat('!Y-m-d', ...)`, puis comparaison entre la date reformatée et le texte saisi (c'est ce qui refuse `2026-02-30`). La durée se calcule avec `diff()->format('%a') + 1`, pour compter le premier et le dernier jour. | N1-10 (fin avant début), N1-11 (2026-02-30), N1-12 (10/04/2026), N1-13 (6 jours) : refusés avec « R2 ». N1-14 (5 jours) : accepté. | à compléter après le commit |
| 3 | 2026-12-18 | Claude | T1 : brancher R1 puis R2 dans `POST /reserver` (ordre fixe, premier refus seul, rien d'enregistré, page réaffichée avec le message d'erreur et la saisie), garder l'enregistrement avec `montant = 0` | **Gardée.** Les contrôles sont dans une classe à part (`src/ValidationSaisie.php`), appelée dans la route avec `??` : R2 n'est lancé que si R1 n'a rien refusé. Cela garde `index.php` court et limite les conflits avec B, qui ajoutera R3 et R4. | Après chaque refus, le nombre de lignes de `reservations` reste le même (10 avant et après). Après N1-09 et N1-14, il passe à 11 puis 12, avec `montant = 0`, `statut = 'confirmee'` et `date_reservation = 2026-03-02`. Essais faits avec `curl` sur le serveur lancé, puis à refaire dans le navigateur. | à compléter après le commit |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : le contrôle de la longueur du nom (n° 1). Il utilisait `mb_strlen`, et la page a répondu « 500 Internal Server Error » dès le premier essai (N1-01), parce que l'extension `mbstring` n'était pas installée. Sans lancer le jeu d'essai, je ne l'aurais pas vu en relisant le code.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : la validation d'une date (R2). `createFromFormat` transforme `2026-02-30` en `2026-03-02` au lieu d'échouer ; je compare donc la date reformatée avec le texte saisi, et si elles diffèrent, la date n'existe pas. Pour la durée, du 2026-04-27 au 2026-05-01 il y a 4 jours d'écart, donc 5 jours en comptant les deux bouts : accepté.
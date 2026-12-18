# Journal de travail : ETU1042

> **Exemple fictif**, rempli pour montrer le niveau attendu. Les noms, les numéros et les hash sont inventés.

- **Nom et prénom** : Raveloarison Ludovic
- **Numéro d'étudiant** : ETU4765
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/ludovicraveloarison-ai/cantine-s3-Ludovic-Miranto.git
- **Binôme** : Razafidranaivo Andriamiranto Navalona (ETU4925)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai verifies (numéros) | Relecture croisée |
|---|---|---|---|---|
| 2026-12-18 | Projet de depart : recuperation et lancement du projet | `28acbfd` | Page d'accueil lancee |  |
| 2026-12-18 | T1 : route `POST /reserver`, enregistrement de la reservation | `bb9cfc2` | |  |
| 2026-12-18 | T2 : validations R1 et R2 | |  |  |

## Difficultés rencontrées

- **Comprehension et modification du code existant.** Au debut, j'avais du mal à savoir precisement quelle partie du fichier `public/index.php` je devais modifier pour realiser T1 et T2. Je risquais de remplacer des parties du code qui fonctionnaient deja. Solution : identifier uniquement la route `POST /reserver` à modifier, conserver le reste du fichier et avancer etape par etape en testant chaque modification.

## Apprentissages

J'ai appris à creer une route POST pour enregistrer une reservation dans une base de donnees SQLite, à recuperer les valeurs d'un formulaire avec `$_POST` et à utiliser les requêtes preparees pour inserer les donnees.

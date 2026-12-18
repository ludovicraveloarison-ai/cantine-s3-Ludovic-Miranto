# Journal de travail : ETU4925

- **Nom et prénom** : Razafindranaivo Andriamiranto Navalona
- **Numéro d'étudiant** : ETU4925
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/ludovicraveloarison-ai/cantine-s3-Ludovic-Miranto.git
- **Binôme** : Raveloarison Ludovic (ETU4765)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 14:30 | Clone du dépôt, `composer install`, `php bin/init-db.php`, prise en main | 28acbfd | Page d'accueil affichée | Vérification du commit initial « Projet de départ » |
| 2026-12-18 16:27 | `git pull` de T1 et T2 de Ludovic et relecture de `public/index.php` | bb9cfc2 | N1-01 à N1-14 | Remarques relevées sur T1/T2 : `$pdo->quote($menu)` au lieu de `prepare`/`execute`, `strlen` au lieu de `mb_strlen`, `strtotime` au lieu de `DateTimeImmutable`, `saisie => []` en cas d'erreur |
| 2026-12-18 16:40 | T3 : R3 (délai de 2 jours) et R4 (disponibilité jour par jour) dans `src/Disponibilite.php` et branchement dans `public/index.php` | 3a5e65d | N1-15 à N1-24 (et N1-01 à N1-14 : 24/24 OK) | En attente de relecture par Ludovic |

## Difficultés rencontrées

- **Branchement de `Disponibilite` avec `strict_types=1`.** `$_POST['couverts']` étant une chaîne de caractères, il faut le convertir en entier `(int) $couverts` lors de l'appel à `Disponibilite::verifierR3EtR4(...)` après validation de R1 et R2.
- **Ordre des règles.** Il faut vérifier `if (!isset($message))` avant d'appeler R3 et R4 pour que R1 et R2 restent prioritaires en cas d'erreur multiple.

## Apprentissages

- J'ai compris comment séparer la logique métier (R3 et R4 dans `src/Disponibilite.php`) de la route `POST /reserver` dans `public/index.php` afin de limiter les conflits Git avec mon binôme.
- J'ai aussi compris pourquoi il faut filtrer sur `statut = 'confirmee'` dans R4 : les réservations annulées ne doivent jamais bloquer les couverts disponibles (cas N1-22).

# Journal IA : ETU4925

- **Nom et prénom** : Razafindranaivo Andriamiranto Navalona
- **Numéro d'étudiant** : ETU4925

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 16:33 | Antigravity (Gemini 4 Hydrogen) | Expliquer comment brancher `src/Disponibilite.php` (T3) dans `public/index.php` après T1/T2, puis appliquer le branchement et tester le niveau 1 | **Gardée.** Import de `App\Disponibilite` et appel conditionnel (`if (!isset($message))`) de `Disponibilite::verifierR3EtR4(...)` avec `(int) $couverts` après R1 et R2. | `php -l` sur `public/index.php` et `src/Disponibilite.php` sans erreur, puis exécution des 24 jeux d'essai `N1-01` à `N1-24` (24 réussis, 0 échec) avec réinitialisation de la base avant chaque cas. | 3a5e65d |

## Bilan personnel

- **Points vérifiés par moi-même / esprit critique :** L'IA a également relevé à la relecture de T1/T2 (`bb9cfc2`) que `public/index.php` utilisait `$pdo->quote($menu)` au lieu d'une requête préparée (`prepare`/`execute`), `strlen` au lieu de `mb_strlen` et `strtotime` au lieu de `DateTimeImmutable`. Ces points restent à signaler à mon binôme lors de la relecture croisée (T4).
- **Une partie de mon code que je sais expliquer sans l'aide de l'IA :** La boucle de R4 dans `src/Disponibilite.php` : pour chaque jour entre `date_debut` et `date_fin`, `couvertsReservesPourJour` additionne les couverts des réservations `confirmee` qui couvrent ce jour (`date_debut <= :jour AND date_fin >= :jour`), puis vérifie que `dejaReserves + couverts <= 120`.

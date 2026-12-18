# Journal IA : ETU1042

> **Exemple fictif.** Chaque usage est déclaré, vérifié, et la décision est justifiée.

- **Nom et prénom** : Raveloarison Ludovic
- **Numéro d'étudiant** : ETU4765

## Usages de l'IA

| N° | Date | Outil | Demande (resume) | Réponse : gardée, modifiee ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | ChatGPT | Comment creer la route POST `/reserver` avec Flight PHP ? | **Gardée et adaptee.** J'ai utilise la methode proposee pour recuperer les champs du formulaire et enregistrer la reservation | Verification de l'enregistrement de la reservation dans la liste | `bb9cfc2` |
| 2 | 2026-12-18 | ChatGPT | Comment ajouter les validations R1 et R2 ? | **Modifiee.** J'ai adapte les validations pour verifier les informations du client, le nombre de couverts, le menu et les dates | À confirmer avec les jeux d'essai R1 et R2 | |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée incomplète, et comment je l'ai remarqué : certaines indications sur les modifications de `public/index.php` n'étaient pas assez précises. J'ai dû demander quelle partie du fichier remplacer pour éviter de supprimer le code déjà fonctionnel. Cela m'a appris à vérifier l'emplacement des modifications avant de les appliquer.

- Une partie de mon code que je sais expliquer sans l'aide de l'IA : la route `POST /reserver`. Elle récupère les informations du formulaire, prépare une requête SQL et enregistre la réservation dans la base de données avec un montant initial de 0 et le statut « confirmée ».

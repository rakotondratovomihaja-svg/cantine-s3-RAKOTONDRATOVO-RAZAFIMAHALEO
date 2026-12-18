# Journal de travail : ETU005002

- **Nom et prénom** : RAZAFIMAHALEO Peter Precieux Netanyahou
- **Numéro d'étudiant** : ETU005002
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/rakotondratovomihaja-svg/cantine-s3-RAKOTONDRATOVO-RAZAFIMAHALEO.git
- **Binôme** : RAKOTONDRATOVO Mihajamampionona Koloina Valimbavaka (ETU004767)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 18/12/2026 15:12 | T3 — Implémentation des règles R3 et R4 | `f3fa910` | À compléter avec les tests R3/R4 exécutés | Relecture par A (ETU004767), selon vérification à confirmer |
| 18/12/2026 15:42 | T4 Relecture croisée de T1 et T2 (R1 et R2) | 2e643c5 | N1-01 à N1-14 | B (ETU005002) a testé le travail de A : règles R1 et R2 vérifiées. |
| 18/12/2026 16:16 | T5 , R5, R6, R7 : calcul du montant (une fonction à part), enregistrement et message |  | | |

## Difficultés rencontrées

- **Problème :** certaines réservations acceptées ou refusées ne donnaient pas le résultat attendu pendant les essais.
- **Cause recherchée :** vérifier la transmission de la date du jour par le formulaire, les conditions de validation et les réservations déjà présentes dans la base SQLite.
- **Solution :** contrôler séparément les règles, respecter leur ordre d'exécution et réinitialiser la base de données avant chaque jeu d'essai indépendant.

## Apprentissages

J'ai appris à vérifier les données reçues depuis un formulaire côté serveur avec PHP, car les contrôles HTML seuls ne suffisent pas à garantir la validité des saisies.

J'ai également compris comment utiliser les requêtes SQL préparées pour calculer les couverts déjà réservés sur une période, en tenant compte uniquement des réservations confirmées.

Enfin, j'ai appris l'importance de respecter l'ordre des règles de gestion et d'utiliser une date fournie en paramètre pour rendre les tests reproductibles.
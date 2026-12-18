# Journal de travail : ETU005002

- **Nom et prénom** : RAZAFIMAHALEO Peter Precieux Netanyahou
- **Numéro d'étudiant** : ETU005002
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/rakotondratovomihaja-svg/cantine-s3-RAKOTONDRATOVO-RAZAFIMAHALEO.git
- **Binôme** : RAKOTONDRATOVO Mihajamampionona Koloina Valimbavaka (ETU004767)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros et résultats) | Test croisé niveau 2 (qui teste quel code ?) | Réponses aux questions de NOTES.md | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|---|---|
| 18/12/2026 15:12 | T3 — Implémentation des règles R3 et R4 | `f3fa910` | N1-15 à N1-24 : tous les tests ont réussi. Les résultats obtenus sont conformes aux résultats attendus. | — | — | Relecture par A (ETU004767). |
| 18/12/2026 15:42 | T4 — Relecture croisée de T1 et T2 (R1 et R2) | `2e643c5` | N1-01 à N1-14 : tous les tests effectués par B sur le travail de A ont réussi. Les règles R1 et R2 fonctionnent conformément aux résultats attendus. | — | — | B (ETU005002) a testé le travail de A. Aucun problème constaté pendant les tests. |
| 18/12/2026 16:16 | T5 — R5, R6 et R7 : calcul du montant, enregistrement et message | `f7b300c` | N2-01 à N2-09 : tous les tests ont réussi. Les montants calculés, enregistrés et affichés correspondent aux résultats attendus. | A (ETU004767) a testé le code T5 de B. Les tests ont réussi et les résultats sont conformes à l'énoncé. | Réponses aux questions de NOTES.md rédigées et vérifiées. | Le travail de B a été testé par A. Aucun problème constaté. |
| 18/12/2026 16:35 | T7 — Tests croisés et réponses aux questions | `39d6f45` | N2-01 à N2-09 : tests réussis et résultats conformes aux valeurs attendues. | B (ETU005002) a testé le code de A et A (ETU004767) a testé le code de B. Les tests des deux côtés ont réussi. | Toutes les réponses aux questions demandées ont été rédigées et vérifiées. | Relecture croisée effectuée entre les deux membres. Les fonctionnalités testées sont conformes aux exigences de l'énoncé. |

## Difficultés rencontrées

- **Problème :** certaines réservations acceptées ou refusées ne donnaient pas toujours le résultat attendu pendant les premiers essais.
- **Cause recherchée :** vérifier la transmission de la date du jour par le formulaire, les conditions de validation et les réservations déjà présentes dans la base SQLite.
- **Solution :** contrôler séparément les règles, respecter leur ordre d'exécution et réinitialiser la base de données avant chaque jeu d'essai indépendant.

Après les corrections et les vérifications, les tests exécutés ont donné les résultats attendus. Les tests croisés ont également permis de confirmer le bon fonctionnement du travail de chaque membre du binôme.

## Apprentissages

J'ai appris à vérifier les données reçues depuis un formulaire côté serveur avec PHP, car les contrôles HTML seuls ne suffisent pas à garantir la validité des saisies.

J'ai également compris comment utiliser les requêtes SQL préparées pour calculer les couverts déjà réservés sur une période, en tenant compte uniquement des réservations confirmées.

Pour le niveau 2, j'ai appris à séparer le calcul du montant dans une fonction dédiée afin de mieux organiser le code. J'ai compris comment calculer le prix de base, appliquer une majoration de 10 %, appliquer une remise de 10 % pour les groupes d'au moins 100 repas et effectuer un arrondi à la centaine supérieure.

J'ai également appris à vérifier que le montant calculé est correctement enregistré dans la base de données et affiché dans le message de confirmation.

Enfin, j'ai compris l'importance de respecter l'ordre des règles de gestion, d'utiliser une date fournie en paramètre pour rendre les tests reproductibles et de réaliser des tests croisés. Cette vérification mutuelle nous a permis de tester le code de chacun et de confirmer que les résultats obtenus étaient conformes aux résultats attendus.
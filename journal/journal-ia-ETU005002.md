# Journal IA : ETU005002

- **Nom et prénom** : RAZAFIMAHALEO Peter Precieux Netanyahou
- **Numéro d'étudiant** : ETU005002

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 18/12/2026 | ChatGPT (GPT-6) | Analyser et proposer l'implémentation des règles R3 et R4 : délai minimal de préparation et vérification de la capacité journalière. | Gardée et adaptée : utilisation de `DateTimeImmutable` pour R3 et d'une requête SQL préparée pour calculer les couverts déjà réservés pour R4. | Relecture du code, vérification de la logique des dates et de la requête SQL, puis tests avec les jeux d'essai N1-15 à N1-24. | `f3fa910` |
| 2 | 18/12/2026 | ChatGPT (GPT-6) | Analyser les erreurs PHP, corriger les problèmes d'importation et vérifier l'intégration de R3 et R4 dans `public/index.php`. | Gardée : correction de la déclaration `strict_types`, suppression des imports en double et vérification de la condition d'insertion avec `$message === ''`. | Relecture de `public/index.php` et vérification de la syntaxe avec `php -l`. | `f3fa910` |
| 3 | 18/12/2026 | ChatGPT (GPT-6) | Analyser les règles R5, R6 et R7 et proposer une méthode de calcul du montant dans `CalculMontant.php`. | Gardée et adaptée : création d'une méthode qui calcule le prix de base, applique la majoration express, applique la remise pour les groupes d'au moins 100 repas, puis effectue l'arrondi à la centaine supérieure. | Relecture des formules et comparaison des résultats attendus avec les neuf jeux d'essai N2-01 à N2-09. Les tests sur l'application doivent également être vérifiés. | À compléter après le commit T5 |
| 4 | 18/12/2026 | ChatGPT (GPT-6) | Intégrer le calcul du montant dans `public/index.php`, récupérer le prix du menu depuis la base et enregistrer le montant calculé. | Gardée et adaptée : récupération du prix avec `SELECT prix FROM menus WHERE code = ?`, appel de `CalculMontant::calculerMontant()` et remplacement de la valeur `0` dans l'INSERT par le montant calculé. | Relecture du code fourni, vérification des paramètres transmis à la méthode et des paramètres de la requête SQL. Vérification syntaxique et tests d'exécution à confirmer. | À compléter après le commit T5 |
| 5 | 18/12/2026 | ChatGPT (GPT-6) | Vérifier la cohérence de l'intégration de T5 dans `public/index.php`. | Gardée : vérification de l'ordre des règles R1 à R7, de l'enregistrement du montant et de son affichage dans le message de confirmation. | Relecture du fichier complet et identification des vérifications restantes : syntaxe PHP, extensions nécessaires et tests de l'application. | À compléter après le commit T5 |
| 6 | 18/12/2026 | ChatGPT (GPT-6) | Répondre aux questions de `NOTES.md` concernant les montants en entiers, l'annulation des réservations et l'utilisation d'une date de référence. | Gardée : explications sur la précision des nombres flottants, la conservation de l'historique des réservations et la reproductibilité des tests grâce à une date passée en paramètre. | Relecture des explications et vérification du raisonnement. L'expression PHP `0.1 + 0.2 == 0.3` peut être vérifiée directement avec PHP. | À compléter après le commit contenant `NOTES.md` |

## Bilan personnel

- **Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu :**

  Une première intégration proposée utilisait la condition `$message === null` pour effectuer l'insertion. Or, dans mon code, `$message` était initialisé avec une chaîne vide (`''`). La condition ne correspondait donc pas à l'état réel de la variable. Je l'ai constaté en relisant le code et j'ai corrigé la condition en `$message === ''`.

- **Une partie de mon code que je sais expliquer sans l'aide de l'IA :**

  Je sais expliquer la méthode `verifierDisponibilite()` de la classe `ControleR3R4`. Elle parcourt chaque jour de la période demandée et utilise une requête SQL pour calculer le nombre total de couverts des réservations confirmées qui chevauchent ce jour. Elle ajoute les couverts demandés et refuse la réservation si le total dépasse 120 couverts. Les réservations annulées ne sont pas prises en compte grâce à la condition `statut = 'confirmee'`.
# Journal IA : ETU005002

- **Nom et prénom** : RAZAFIMAHALEO Peter Precieux Netanyahou
- **Numéro d'étudiant** : ETU005002

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 18/12/2026 | ChatGPT (GPT-6) | Analyser et proposer l'implémentation des règles R3 et R4 : délai minimal de préparation et vérification de la capacité journalière. | Gardée et adaptée : utilisation de `DateTimeImmutable` pour R3 et d'une requête SQL préparée pour calculer les couverts déjà réservés pour R4. | Relecture du code, vérification de la logique des dates et de la requête SQL, puis tests avec les jeux d'essai N1-15 à N1-24. | f3fa910 |
| 2 | 18/12/2026 | ChatGPT (GPT-6) | Analyser les erreurs PHP, corriger les problèmes d'importation et vérifier l'intégration de R3 et R4 dans `public/index.php`. | Gardée : correction de la déclaration `strict_types`, suppression des imports en double et vérification de la condition d'insertion avec `$message === ''`. | Vérification de la syntaxe avec `php -l` et relecture du fichier `public/index.php`. | f3fa910 |


## Bilan personnel

- **Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu :**

  Une première intégration proposée utilisait la condition `$message === null` pour effectuer l'insertion. Or, dans mon code, `$message` était initialisé avec une chaîne vide (`''`). La condition ne correspondait donc pas à l'état réel de la variable. Je l'ai constaté en relisant le code et j'ai corrigé la condition en `$message === ''`.

- **Une partie de mon code que je sais expliquer sans l'aide de l'IA :**

  Je sais expliquer la méthode `verifierDisponibilite()` de la classe `ControleR3R4`. Elle parcourt chaque jour de la période demandée et utilise une requête SQL pour calculer le nombre total de couverts des réservations confirmées qui chevauchent ce jour. Elle ajoute les couverts demandés et refuse la réservation si le total dépasse 120 couverts. Les réservations annulées ne sont pas prises en compte grâce à la condition `statut = 'confirmee'`.
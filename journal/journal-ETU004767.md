# Journal de travail : ETU004767

- **Nom et prénom** : RAKOTONDRATOVO Mihajamampionona Koloina Valimbavaka
- **Numéro d'étudiant** : ETU004767
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/rakotondratovomihaja-svg/cantine-s3-RAKOTONDRATOVO-RAZAFIMAHALEO.git
- **Binôme** : RAZAFIMAHALEO Peter Précieux Netanyahou (ETU005002)

## Journal des tâches

Une ligne par tâche (ou par correction importante).

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 14:51|T1 |47199da | |RAKOTONDRATOVO Mihajamampionona Koloina Valimbavaka , aucun|
| 15:01 |T2 |ca27147 | |RAKOTONDRATOVO Mihajamampionona Koloina Valimbavaka , aucun |
| 2026-12-18 |T4 |c0fedad | N1-17 -> N1-24| RAKOTONDRATOVO Mihajamampionona Koloina Valimbavaka , les dates inserer dans le navigateur avait des espace donc les donne de test comme le numero 17 etait refuse,mais cela a ete corrige|
| 2026-12-18 | T6| 6eecd68 | | Relecture de B à faire |
| 2026-12-18 | T7 | fd1ff07 | N2-1 -> N2-09 | Relecture croisée|

## Difficultés rencontrées

Pour calculer le remboursement, il fallait comparer la date du jour reçue dans le formulaire avec le premier jour de la réservation, sans utiliser l'horloge du serveur. J'ai vérifié les cas de remboursement complet, à 50 % et nul, ainsi que les refus, sur une copie temporaire de la base pour ne pas modifier les données de travail.

## Apprentissages

La route d'annulation met à jour la réservation au lieu de supprimer sa ligne : le statut, la date d'annulation et le remboursement changent, mais le montant initial est conservé. Pour le remboursement de 50 %, `intdiv($montant * 50, 100)` permet de garder un résultat entier en Ariary. Les cas de test doivent couvrir les limites (7 jours, 3 jours, 2 jours) et les refus (réservation commencée, déjà annulée, numéro inconnu).

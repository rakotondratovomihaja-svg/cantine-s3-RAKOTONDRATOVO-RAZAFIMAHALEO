# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A | | ETU | |
| Étudiant B | | ETU | |

Adresse du dépôt public : 

---

## Aide-mémoire

### Flight : lire un formulaire et réafficher la page

```php
Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client = $donnees['client'] ?? '';              // '' si le champ est absent

    // ... contrôles, enregistrement ...

    Flight::render('accueil', [
        // mêmes clés que dans la route GET / : reservations, menus, message, type, saisie, dateJour
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    // $id vient de l'adresse : /annuler/6 donne '6'
});
```

### PDO : requête préparée

```php
$pdo = Database::connexion();

$stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
$stmt->execute([':code' => $menu]);
$prix = $stmt->fetchColumn();        // false si aucune ligne

$stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
$stmt->execute([':id' => $id]);
$ligne = $stmt->fetch();             // tableau, ou false si aucune ligne
```

- `INSERT` et `UPDATE` : même principe, avec `execute([...])`. `$pdo->lastInsertId()` donne le numéro créé.
- `SUM(colonne)` additionne, `COALESCE(SUM(colonne), 0)` donne 0 quand il n'y a aucune ligne.
- Les dates `AAAA-MM-JJ` se comparent comme du texte : `'2026-03-10' <= '2026-03-12'` est vrai, en PHP comme en SQL.

### Dates en PHP

```php
// Écart en jours entre deux dates (négatif si la seconde est avant la première)
$a = new DateTime('2026-03-02');
$b = new DateTime('2026-03-10');
$ecart = (int) $a->diff($b)->format('%r%a');      // 8

// Vérifier qu'une date existe vraiment
$d = DateTime::createFromFormat('!Y-m-d', $texte);
$valide = $d !== false && $d->format('Y-m-d') === $texte;   // 2026-02-30 : faux

// Passer au jour suivant
$jour = new DateTime('2026-03-10');
$jour->modify('+1 day');                           // 2026-03-11
```

### Argent : entiers seulement

```php
$dixPourCent = intdiv($montant * 10, 100);   // division entière : pas de virgule
```

Pour l'arrondi à la centaine supérieure, les résultats à obtenir sont : 4 950 → 5 000, 5 000 → 5 000, 5 001 → 5 100.
Cherchez une méthode avec `intdiv` ou avec `%` (le reste de la division), puis vérifiez-la sur ces trois valeurs.

---

## Nos décisions

(Écrivez ici les choix du binôme : où se trouve chaque règle, pourquoi, les difficultés.)

---

## Réponses aux questions de réflexion

### Niveau 1
## Réponses aux questions

1. Les champs du formulaire sont en texte libre. Pourquoi ne pas compter seulement sur les contrôles du navigateur (champ « nombre », champ « date ») ?

Les contrôles du navigateur améliorent la saisie, mais ils ne garantissent pas la validité des données. Un utilisateur peut contourner ces contrôles ou envoyer directement une requête HTTP avec des valeurs incorrectes. Il est donc indispensable de vérifier toutes les données côté serveur avant d'effectuer une opération sur la base de données.

2. Une réservation annulée ne doit jamais compter dans la disponibilité. Dans votre code, à quel endroit cette règle est-elle appliquée ? Que verrait Mme Hanta si on l'oubliait ?

Cette règle est appliquée dans la requête SQL de la méthode `verifierDisponibilite()` du fichier `src/ControleR3R4.php`, grâce à la condition `WHERE statut = 'confirmee'`. Elle permet de comptabiliser uniquement les réservations confirmées. Si cette condition était oubliée, la réservation annulée de Mme Hanta (50 couverts) serait encore comptabilisée. Elle pourrait donc voir une nouvelle réservation refusée à tort à cause d'une capacité considérée comme déjà occupée.

3. Pourquoi vérifier les règles dans un ordre fixe ? Donnez un exemple de saisie qui viole deux règles à la fois, et indiquez laquelle s'affiche.

Il faut vérifier les règles dans un ordre fixe pour garantir un comportement prévisible et afficher toujours la première erreur rencontrée. L'ordre imposé est R1, puis R2, R3 et R4. Par exemple, si la date du jour fournie est le 10 mars et que le client demande une réservation à partir du 11 mars avec 11 couverts, alors que 110 couverts sont déjà réservés ce jour-là, la saisie viole R3 (délai insuffisant) et R4 (capacité dépassée). C'est le message de R3 qui s'affiche, car cette règle est vérifiée avant R4.



### Niveau 2

### 1. Pourquoi garde-t-on l'argent en entiers (Ariary) plutôt qu'en nombres à virgule ?

On conserve les montants en entiers, car l'Ariary est manipulé ici sans avoir besoin de fractions. Cela évite les erreurs de précision liées aux nombres flottants (`float`) en informatique.

En PHP, l'expression :

```php
var_dump(0.1 + 0.2 == 0.3);
```

renvoie :

```text
bool(false)
```

Cela s'explique par le fait que les nombres décimaux comme `0.1` et `0.2` ne peuvent pas toujours être représentés exactement en mémoire avec le format binaire utilisé par les nombres flottants. Leur addition produit donc une petite différence de précision.

En utilisant des entiers pour représenter les montants en Ariary, on évite ce problème et on obtient des calculs monétaires plus fiables. Pour les arrondis, on utilise notamment `intdiv()`.

### 2. Pourquoi marquer la réservation « annulée » plutôt que de supprimer la ligne ?

On marque une réservation comme « annulée » afin de conserver son historique dans la base de données, au lieu de supprimer définitivement son enregistrement.

Une suppression ferait notamment perdre :
- **L'historique de la réservation** : le nom du client, le menu choisi, le nombre de couverts, les dates et le montant prévu.
- **La trace de l'annulation** : on ne pourrait plus savoir qu'une réservation avait existé puis avait été annulée.

En conservant la ligne avec le statut `annulee`, on garde une trace de l'opération. De plus, la vérification de disponibilité peut exclure les réservations annulées grâce à la condition `statut = 'confirmee'`.

### 3. Pourquoi passer la date du jour en paramètre plutôt que de lire l'horloge du serveur ?

Passer la date du jour en paramètre permet de rendre les calculs indépendants de l'horloge réelle du serveur.

Cela présente deux avantages importants pour les tests :

- **Des tests reproductibles** : on peut utiliser toujours la même date de référence et obtenir les mêmes résultats, même si les tests sont exécutés à des jours différents.
- **La simulation de différentes situations** : on peut tester facilement une réservation passée, présente ou future en modifiant uniquement la date fournie, sans changer l'horloge du serveur.

Cette méthode rend donc les tests plus fiables, prévisibles et faciles à répéter.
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

1. 
2. 
3. 

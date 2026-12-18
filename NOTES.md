# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A | RASAMOELISON Solotiana Andrianina| ETU004830 | andrianina2430 |
| Étudiant B | RANDRIANALIJAONA Miora Hanitra| ETU004896 | miorandrianalijaona-arch  |

Adresse du dépôt public : https://github.com/andrianina2430/cantine-s3--RASAMOELISON---RANDRIANALIJAONA-.git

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

1. Les contrôles du navigateur (champ « nombre », champ « date ») se contournent facilement : outils de développement, requête envoyée directement avec curl, navigateur ancien. Le serveur reçoit donc n'importe quel texte. Seul le contrôle en PHP est fiable ; celui du navigateur n'est qu'un confort pour l'utilisateur.
2. La règle est appliquée dans `Disponibilite::verifierR4()` (fichier `src/Disponibilite.php`), dans la requête SQL de disponibilité, avec la condition `statut = 'confirmee'`. Si on l'oubliait, Mme Hanta verrait des refus « plus de places » alors que des places ont été libérées : par exemple le 2026-03-10, la réservation annulée n° 4 (50 couverts) compterait avec les 80 du Collège Andohalo, et 40 couverts seraient refusés (170 > 120) au lieu d'être acceptés (80 + 40 = 120).
3. Avec un ordre fixe, le message affiché est toujours le même pour une même saisie, et chaque contrôle peut s'appuyer sur les précédents (R3 et R4 supposent que les dates sont valides et que les couverts sont un entier). Exemple : couverts « 0 » avec un début le 2026-03-03 viole R1 et R3 ; seul « R1 : ... » s'affiche, car R1 passe avant R3.


### Niveau 2

1. En PHP, `0.1 + 0.2 == 0.3` donne `false` : les nombres à virgule sont stockés en binaire et 0.1 ou 0.2 n'ont pas de représentation exacte, donc la somme vaut 0.30000000000000004. Pour de l'argent, ces petites erreurs s'accumulent et faussent les montants. Avec des entiers (Ariary) et `intdiv`, les calculs sont exacts.
2. Avec une suppression, on perdrait par exemple le montant d'origine (et donc ce que le client avait payé) ainsi que la date d'annulation et le remboursement accordé ; on perdrait aussi la trace que la réservation a existé (client, dates). Avec le statut `annulee`, tout cela reste consultable, et la réservation est simplement ignorée pour la disponibilité (R4).
3. Avec la date du jour en paramètre, les tests sont reproductibles : le même cas donne le même résultat quel que soit le jour où on le passe, ce qui permet de comparer avec le résultat attendu de l'énoncé. On peut aussi tester les cas limites (écart de 2, 4, 5, 7 jours) en changeant simplement la date, sans attendre ni modifier l'horloge du serveur.
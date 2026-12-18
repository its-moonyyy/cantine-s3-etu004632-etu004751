# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A | RAKOTOMALALA Itso Hasiniavo Miriaka | ETU4751 | its-moonyyy |
| Étudiant B | RABARIJAONA Andrianjo Fanaja | ETU4632 | Lukato0 |

Adresse du dépôt public : https://github.com/its-moonyyy/cantine-s3-etu004632-etu004751.git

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

- T1 : la réservation est traitée par la route `POST /reserver` dans `public/index.php`.
- T2 : R1 et R2 sont validées dans cette route. R1 vérifie le nom trimé (1 à 40 caractères), les couverts (entier de 1 à 50) et le menu en base. R2 vérifie les dates réelles au format `AAAA-MM-JJ`, l'ordre début/fin et une durée maximale de 5 jours.
- T3 : R3 compare la date de début à la date du jour reçue (délai minimum de 2 jours). R4 parcourt la période et additionne, pour chaque jour, les couverts des seules réservations confirmées avec `SUM(couverts)`.
- T5 : la fonction `calculerMontant()` dans `public/index.php` applique dans l'ordre le prix de base, la majoration de 10 % si le délai est de 2 à 4 jours, la remise de 10 % à partir de 100 repas, puis l'arrondi à la centaine supérieure. Les pourcentages utilisent `intdiv` et l'arrondi utilise `intdiv($montant + 99, 100) * 100`.
- T6 : `POST /annuler/@id` refuse une réservation inconnue, déjà annulée ou commencée. Sinon, un `UPDATE` préparé garde la ligne, passe son statut à `annulee` et enregistre la date et le remboursement : 0 % à 0–2 jours, 50 % à 3–6 jours et 100 % à partir de 7 jours.
- L'action affiche le résultat avec les variables `$message` et `$type` dans la vue `accueil`. Les dates et l'argent restent des valeurs explicites : le serveur ne lit pas l'horloge et les montants sont des entiers en Ariary.

---

## Réponses aux questions de réflexion

### Niveau 1

1. Les contrôles du navigateur peuvent être contournés (modifier la page ou envoyer la requête autrement). Il faut donc vérifier les données sur le serveur.
2. Cette règle doit être appliquée dans R4 (`POST /reserver`) : on compte seulement les réservations avec `statut = 'confirmee'`. Si on l'oublie, une réservation annulée bloque encore des places.
3. L'ordre fixe évite des messages différents pour la même erreur. Exemple : nom vide et date `10/04/2026` -> R1 et R2 sont violées, mais on affiche R1 car R1 est vérifié avant R2.

### Niveau 2

1. Les nombres à virgule peuvent être imprécis : en PHP, `0.1 + 0.2 == 0.3` vaut `false`. Les Ariary entiers évitent ces erreurs ; les pourcentages se calculent avec `intdiv`.
2. On annule en changeant le statut pour garder l'historique et les informations de remboursement. La réservation annulée ne compte plus dans la disponibilité.
3. La date fournie rend les tests reproductibles et permet de choisir la date utilisée, sans dépendre de l'horloge du serveur.

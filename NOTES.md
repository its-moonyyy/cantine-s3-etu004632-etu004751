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

- T1 : route `POST /reserver` créée dans `public/index.php`.
- T2 : R1 et R2 sont codées dans `public/index.php` (route `POST /reserver`).
  - R1 : nom trimé (1 à 40 caractères), couverts = chiffres seulement puis entier entre 1 et 50, menu vérifié en base.
  - R2 : dates réelles `AAAA-MM-JJ` (début, fin, date du jour), fin >= début, durée max 5 jours.
- T3 : R3 et R4 sont codées dans `public/index.php` (route `POST /reserver`)
  - R3 : Le premier jour doit tomber au moins 2 jours après la date du jour
  - R4 : Boucle jour par jour sur toute la période de reservation
- T5 : R5, R6 et R7 sont calculées par `calculerMontant()` dans `public/index.php`.
- T6 : R8 est dans `POST /annuler/@id`. Écart = début − date du jour : < 0 refus, 0–2 jours 0 %, 3–6 jours 50 %, 7 jours ou plus 100 %. Un `UPDATE` préparé enregistre l’annulation et le remboursement.

---

## Réponses aux questions de réflexion

### Niveau 1

1. Les contrôles du navigateur peuvent être contournés (modifier la page ou envoyer la requête autrement). Il faut donc vérifier les données sur le serveur.
2. Cette règle doit être appliquée dans R4 (`POST /reserver`) : on compte seulement les réservations avec `statut = 'confirmee'`. Si on l'oublie, une réservation annulée bloque encore des places.
3. L'ordre fixe évite des messages différents pour la même erreur. Exemple : nom vide et date `10/04/2026` -> R1 et R2 sont violées, mais on affiche R1 car R1 est vérifié avant R2.

### Niveau 2

1. 
2. 
3.

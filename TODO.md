# TODO — Cantine Tsara Sakafo (guide complet, pas à pas)

> But : faire le TP en binôme sans se perdre.  
> Règle : **ne pas modifier** `schema.sql` ni `seed.sql`. Ne jamais commit `vendor/` ni `data/*.db`.

---

## 0) Scan du projet (point de départ)

### Ce qui existe déjà
- `public/index.php` : route `GET /` seulement (affiche la page).
- `views/accueil.php` : page unique prête (formulaire `/reserver` + boutons `/annuler/@id`).
- `src/Database.php` : connexion SQLite.
- `schema.sql` / `seed.sql` : tables + 10 réservations de démo.
- `bin/init-db.php` : recrée la base.
- `NOTES.md` : aide-mémoire + endroit pour réponses.
- `modeles/` : modèles de journaux.
- `AIDE-GIT.md` : aide Git.

### Ce qui manque
- Route `POST /reserver` (R1 à R7).
- Route `POST /annuler/@id` (R8).
- Bonus B1 (optionnel).
- `NOTES.md` rempli.
- Journaux dans `journal/`.
- Tags `niveau-1` et `niveau-2`.

---

## 1) Règles importantes (à respecter partout)

- Argent = **entiers Ar** seulement (`intdiv`, pas de float, pas de `round()` sur float).
- Date du jour = champ formulaire `date_jour` (**jamais** `date()`, `time()`, `new DateTime()` sans argument).
- Une annulation = `statut='annulee'` (on ne supprime jamais une ligne).
- Un refus = **rien enregistré** + message qui commence par `R1`/`R2`/`R3`/`R4`/`R8`/`B1`.
- Ordre des contrôles : **R1 -> R2 -> R3 -> R4** (-> B1 après R4 en bonus).
- Après action, toujours `Flight::render('accueil', [...])` avec : `reservations`, `menus`, `message`, `type`, `saisie`, `dateJour`.
- SQL toujours préparé : `prepare()` + `execute()` (jamais coller une variable dans la requête).

---

## 2) Commandes de base (à connaître)

### Commandes projet (terminal, dans le dossier du projet)
```bash
cd /home/moonyyy/DATA/itu/s3/exam/cantine-tp-s3

# Installer les dépendances PHP
composer install

# (ré)créer la base de démo
php bin/init-db.php

# Lancer le serveur local
composer start
# puis ouvrir http://localhost:8000
```

### Commandes Git (à utiliser tout le temps)
```bash
# voir l'état
git status

# récupérer le travail du binôme AVANT de coder
git pull

# voir ce qui a changé
git diff

# ajouter les fichiers
git add .

# commit
git commit -m "T1 : ..."

# pousser
git push

# voir l'historique + hash (pour le journal)
git log --oneline
```

### Commandes reset test (avant de rejouer un cas d'annulation)
```bash
php bin/init-db.php
```

---

## 3) Étape Git 0 — préparation (chacun, 1 fois)

### Commandes à lancer
```bash
git --version
git config --global user.name "Prénom Nom"
git config --global user.email "votre.adresse@exemple.com"
```

### Modification de code
- Aucune.

### Modification de NOTES.md
- Aucune (pour l'instant).

### Modification de journal
- Aucune.

### Commit à faire
- Aucun.

---

## 4) Étape Git 1 — dépôt public (Étudiant A)

### Commandes / actions
1. Créer un dépôt public vide sur GitHub/GitLab : `cantine-s3-<nom1>-<nom2>` (sans README auto).
2. Ajouter B en collaborateur.
3. Dans le dossier du projet :

```bash
cd /home/moonyyy/DATA/itu/s3/exam/cantine-tp-s3
git init
git add .
git commit -m "Projet de départ"
git branch -M main
git remote add origin https://github.com/<compte>/cantine-s3-<nom1>-<nom2>.git
git push -u origin main
```

### Modification de code
- Aucune (kit intact).

### Modification de NOTES.md
- Aucune (ou juste préparer plus tard).

### Modification de journal
- Aucune.

### Commit à faire
- `Projet de départ`

---

## 5) Étape Git 2 — clone (Étudiant B)

### Commandes à lancer
```bash
git clone https://github.com/<compte>/cantine-s3-<nom1>-<nom2>.git
cd cantine-s3-<nom1>-<nom2>
composer install
php bin/init-db.php
composer start
```

### Modification de code
- Aucune.

### Modification de NOTES.md
- Aucune.

### Modification de journal
- Aucune.

### Commit à faire
- Aucun (B clone seulement).

---

## 6) T1 — Route POST /reserver (squelette) (A code, B relit)

### Modification de code
Fichier : `public/index.php` (ajouter avant `Flight::start()`)

- [x] Ajouter la route :
```php
Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();
    $donnees = Flight::request()->data->getData();

    $client = trim((string) ($donnees['client'] ?? ''));
    $menu = (string) ($donnees['menu'] ?? '');
    $couverts = (string) ($donnees['couverts'] ?? '');
    $dateDebut = (string) ($donnees['date_debut'] ?? '');
    $dateFin = (string) ($donnees['date_fin'] ?? '');
    $dateJour = (string) ($donnees['date_jour'] ?? '2026-03-02');

    // TODO T2/T3/T5 : contrôles R1..R4 puis calcul montant

    // TODO succès temporaire (niveau 1) : INSERT réservation confirmée, montant 0
    // puis re-render

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => 'R1 : TODO - contrôles à implémenter',
        'type' => 'erreur',
        'saisie' => $donnees,
        'dateJour' => $dateJour,
    ]);
});
```
- [x] Garder la route `GET /` telle quelle.
- [x] S'assurer que le render renvoie toujours les clés : `reservations, menus, message, type, saisie, dateJour`.

### Modification de NOTES.md
- [x] Ajouter dans "Nos décisions" : "T1 : route POST /reserver créée dans public/index.php, rendu de la page via Flight::render".

### Modification de journal
- [x] Créer vos journaux à partir des modèles (voir étape journaux) puis ajouter la ligne T1.
- [x] Noter le hash du commit T1 après coup.

### Commandes à lancer
```bash
git pull
# coder T1
composer start
# tester dans le navigateur : envoyer le formulaire (doit afficher un message, pas d'erreur PHP)
git status
git diff
git add public/index.php NOTES.md
git commit -m "T1 : route POST /reserver squelette"
git push
git log --oneline
```

### Commit à faire
- `T1 : route POST /reserver squelette`

---

## 7) T2 — R1 et R2 (validation saisies + dates) (A code, B relit)

### Modification de code
Fichier : `public/index.php` (dans `POST /reserver`)

#### R1 à coder
- [x] `client` trimé ; longueur 1 à 40 sinon refus.
- [x] `couverts` : entier strict 1 à 50.
  - accepter seulement chiffres (ex: regex `^[0-9]+$`) puis convertir en int.
  - refuser `0`, `51`, `abc`, `12,5`.
- [x] `menu` existe en base :
```php
$stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
$stmt->execute([':code' => $menu]);
$prixMenu = $stmt->fetchColumn();
if ($prixMenu === false) { /* R1 */ }
```
- [x] Si erreur R1 : render avec `message` qui commence par `R1 : ...`, `type='erreur'`, `saisie=$donnees`, pas d'INSERT.

#### R2 à coder
- [x] Vérifier date valide `AAAA-MM-JJ` réelle :
```php
$d = DateTime::createFromFormat('!Y-m-d', $dateDebut);
$ok = $d !== false && $d->format('Y-m-d') === $dateDebut;
```
- [x] Même chose pour `date_fin` (et idéalement `date_jour`).
- [x] `date_fin >= date_debut`.
- [x] Durée <= 5 jours (inclusif). Exemple : début 10, fin 14 = 5 jours.
```php
$debut = new DateTime($dateDebut);
$fin = new DateTime($dateFin);
$nbJours = (int) $debut->diff($fin)->format('%r%a') + 1;
```
- [x] Si erreur R2 : message commence par `R2 : ...`.

### Modification de NOTES.md
- [x] Ajouter dans "Nos décisions" : où est codée R1/R2 (dans POST /reserver) et comment les couverts sont validés.

### Modification de journal
- [x] Ligne T2 : date, hash, cas N1 testés, qui a relu.

### Commandes à lancer
```bash
git pull
php bin/init-db.php
composer start
# tester les cas N1-01 à N1-14
git add public/index.php NOTES.md
git commit -m "T2 : validation R1 et R2"
git push
git log --oneline
```

### Tests rapides à faire (minimum T2)
- [x] N1-01 nom vide -> R1
- [x] N1-06 couverts abc -> R1
- [x] N1-08 menu inconnu -> R1
- [x] N1-10 fin avant début -> R2
- [x] N1-11 2026-02-30 -> R2
- [x] N1-13 6 jours -> R2
- [x] N1-14 5 jours -> accepté (si R3/R4 pas encore bloquants, adapter le test)

### Commit à faire
- `T2 : validation R1 et R2`

---

## 8) T3 — R3 et R4 (délai + disponibilité) (B code, A relit)

### Modification de code
Fichier : `public/index.php` (ou fonction dans `src/`)

#### R3 à coder
- [x] Écart entre `date_jour` et `date_debut` :
```php
$jour = new DateTime($dateJour);
$debut = new DateTime($dateDebut);
$ecartDebut = (int) $jour->diff($debut)->format('%r%a');
```
- [x] Si `$ecartDebut < 2` => refus `R3 : ...` (0 = jour même, 1 = demain).
- [x] Si `$ecartDebut >= 2` => OK.

#### R4 à coder
- [x] Boucler sur chaque jour de la période demandée.
- [x] Pour chaque jour, calculer les couverts déjà réservés confirmés qui couvrent ce jour :
```php
$stmt = $pdo->prepare(
    "SELECT COALESCE(SUM(couverts), 0)
     FROM reservations
     WHERE statut = 'confirmee'
       AND date_debut <= :jour
       AND date_fin >= :jour"
);
$stmt->execute([':jour' => $jourCourant]);
$deja = (int) $stmt->fetchColumn();
```
- [x] Vérifier : `$deja + $couvertsDemandes <= 120`.
- [x] Si un jour dépasse => refus `R4 : ...` (toute la demande refusée).
- [x] Ne compter **que** `confirmee` (les annulées ne comptent pas).

#### Succès niveau 1 (si pas encore R5-R7)
- [x] INSERT préparé :
```php
$stmt = $pdo->prepare(
    "INSERT INTO reservations (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation, date_annulation, remboursement)
     VALUES (:client, :menu, :couverts, :date_debut, :date_fin, :montant, 'confirmee', :date_reservation, NULL, 0)"
);
$stmt->execute([
    ':client' => $client,
    ':menu' => $menu,
    ':couverts' => $couvertsDemandes,
    ':date_debut' => $dateDebut,
    ':date_fin' => $dateFin,
    ':montant' => 0, // remplacé en T5
    ':date_reservation' => $dateJour,
]);
```
- [x] Après INSERT : re-render avec message succès.

### Modification de NOTES.md
- [x] Ajouter dans "Nos décisions" : où est codée R4 (requête SUM sur confirmées, boucle jour par jour).

### Modification de journal
- [x] Ligne T3 : hash, cas N1-15 à N1-24 testés, relecture.

### Commandes à lancer
```bash
git pull
php bin/init-db.php
composer start
# tester N1-15 à N1-24
git add public/index.php NOTES.md
git commit -m "T3 : délai R3 et disponibilité R4"
git push
git log --oneline
```

### Tests rapides à faire (minimum T3)
- [x] N1-15 début jour même -> R3
- [x] N1-17 début dans 2 jours -> accepté
- [x] N1-18 110+10=120 -> accepté
- [x] N1-19 110+11=121 -> R4
- [x] N1-22 annulée ignorée -> accepté
- [x] N1-23 chevauchement période -> R4

### Commit à faire
- `T3 : délai R3 et disponibilité R4`

---

## 9) T4 — Tests niveau 1 + questions N1 + tag niveau-1

### Modification de code
- [x] Corriger les bugs trouvés pendant les tests (petits commits de correction si besoin).

### Modification de NOTES.md
- [x] Remplir "Niveau 1 - question 1" (pourquoi pas seulement contrôles navigateur).
- [x] Remplir "Niveau 1 - question 2" (où la règle "annulée ne compte pas" est appliquée).
- [x] Remplir "Niveau 1 - question 3" (ordre des règles + exemple de 2 règles violées).
- [x] Compléter "Nos décisions" si besoin.

### Modification de journal
- [x] Remplir les lignes T1-T4 dans le journal de chaque étudiant.
- [x] Ajouter la relecture croisée (A a testé le code de B / B a testé le code de A).
- [x] Mettre les numéros de jeux d'essai vérifiés.

### Commandes à lancer
```bash
git pull
php bin/init-db.php
composer start
# tester tous les N1-01 à N1-24

# si correction
git add public/index.php
git commit -m "T4 : corrections après tests niveau 1"
git push

# mettre à jour notes/journaux
git add NOTES.md journal/
git commit -m "T4 : tests niveau 1, notes et journaux"
git push

# tag niveau 1 (sur le dernier commit du niveau)
git tag niveau-1
git push origin niveau-1

# vérifier
git log --oneline --decorate -5
```

### Commits à faire (exemples)
- `T4 : corrections après tests niveau 1` (si besoin)
- `T4 : tests niveau 1, notes et journaux`
- (tag) `niveau-1`

---

## 10) T5 — R5 R6 R7 (calcul du montant) (B code, A relit)

### Modification de code
Fichiers possibles :
- `public/index.php` (simple), ou
- `src/ReservationService.php` / `src/Prix.php` (plus propre, fonction à part). 

#### Fonction à créer (obligatoire selon sujet : "une fonction à part")
Exemple de signature :
```php
function calculerMontant(int $couverts, int $nbJours, int $prixMenu, int $ecartJours): int
{
    $repas = $couverts * $nbJours;
    $base = $repas * $prixMenu;

    // R5 majoration express : écart 2 à 4 jours
    $majoration = ($ecartJours >= 2 && $ecartJours <= 4) ? intdiv($base * 10, 100) : 0;
    $apresMajoration = $base + $majoration;

    // R6 remise grand groupe : repas >= 100
    $remise = ($repas >= 100) ? intdiv($apresMajoration * 10, 100) : 0;
    $apresRemise = $apresMajoration - $remise;

    // R7 arrondi centaine supérieure
    $montant = intdiv($apresRemise + 99, 100) * 100;

    return $montant;
}
```

- [x] Vérifier R7 avec les 3 valeurs du sujet : 4950->5000, 5000->5000, 5001->5100.
- [x] Dans `POST /reserver`, calculer le montant avant INSERT.
- [x] Récupérer le prix du menu depuis la DB (déjà fait en R1).
- [x] Calculer `nbJours` inclusif.
- [x] Calculer `ecartJours` entre `date_jour` et `date_debut`.
- [x] Remplacer `montant = 0` par le montant calculé.
- [x] Mettre le montant dans le message de succès.

### Modification de NOTES.md
- [x] Ajouter dans "Nos décisions" : formule de calcul, où est la fonction, comment l'arrondi est fait.

### Modification de journal
- [x] Ligne T5 : hash, cas N2-01 à N2-09 testés, relecture.

### Commandes à lancer
```bash
git pull
php bin/init-db.php
composer start
# tester N2-01 à N2-09

git add public/index.php src/ NOTES.md
git commit -m "T5 : calcul montant R5 R6 R7"
git push
git log --oneline
```

### Tests rapides à faire (minimum T5)
- [x] N2-01 base classique -> 60 000 Ar
- [x] N2-04 majoration 4 jours -> 33 000 Ar
- [x] N2-07 remise 100 repas -> 270 000 Ar
- [x] N2-09 majoration+remise+arrondi -> 467 800 Ar

### Commit à faire
- `T5 : calcul montant R5 R6 R7`

---

## 11) T6 — Route POST /annuler/@id + R8 (A code, B relit)

### Modification de code
Fichier : `public/index.php`

- [x] Ajouter la route :
```php
Flight::route('POST /annuler/@id', function (string $id) {
    $pdo = Database::connexion();
    $donnees = Flight::request()->data->getData();
    $dateJour = (string) ($donnees['date_jour'] ?? '2026-03-02');

    // 1) charger réservation
    $stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $reservation = $stmt->fetch();

    // 2) contrôles R8 : inconnue / déjà annulée / déjà commencée
    // 3) calcul écart entre dateJour et date_debut
    // 4) pourcentage remboursement : >=7 => 100, 3..6 => 50, 0..2 => 0, <0 => refus
    // 5) UPDATE statut/date_annulation/remboursement
    // 6) render succès
});
```

#### R8 à coder
- [x] Réservation inconnue => `R8 : réservation inconnue`.
- [x] Déjà annulée => `R8 : réservation déjà annulée`.
- [x] Écart = jours entre `date_jour` et `date_debut` de la réservation.
  - `< 0` (déjà commencée) => refus `R8 : ...`
  - `0..2` => 0%
  - `3..6` => 50%
  - `>=7` => 100%
- [x] Remboursement entier :
```php
$remboursement = intdiv((int) $reservation['montant'] * $pourcentage, 100);
```
- [x] UPDATE préparé :
```php
$stmt = $pdo->prepare(
    "UPDATE reservations
     SET statut = 'annulee', date_annulation = :date_annulation, remboursement = :remboursement
     WHERE id = :id"
);
$stmt->execute([
    ':date_annulation' => $dateJour,
    ':remboursement' => $remboursement,
    ':id' => $id,
]);
```
- [x] Message succès avec montant remboursé.

### Modification de NOTES.md
- [x] Ajouter dans "Nos décisions" : règle R8, calcul écart, update SQL.

### Modification de journal
- [x] Ligne T6 : hash, cas N2-10 à N2-19 testés, relecture.

### Commandes à lancer
```bash
git pull
php bin/init-db.php
composer start
# tester N2-10 à N2-19 (reset DB entre les cas d'annulation)

git add public/index.php NOTES.md
git commit -m "T6 : annulation R8"
git push
git log --oneline
```

### Tests rapides à faire (minimum T6)
- [x] N2-10 résa 1, 2026-03-02 -> 648 000 Ar
- [x] N2-15 résa 3, J-2 -> 0 Ar
- [x] N2-17 résa 5 commencée -> refus R8
- [x] N2-18 résa 4 déjà annulée -> refus R8
- [x] N2-19 résa 99 inconnue -> refus R8

### Commit à faire
- `T6 : annulation R8`

---

## 12) T7 — Tests niveau 2 + questions N2

### Modification de code
- [x] Corriger bugs éventuels (si besoin).

### Modification de NOTES.md
- [x] Remplir "Niveau 2 - question 1" (entiers vs floats, `0.1 + 0.2`).
- [x] Remplir "Niveau 2 - question 2" (pourquoi annuler et pas supprimer).
- [x] Remplir "Niveau 2 - question 3" (date du jour en paramètre).
- [x] Vérifier que "Nos décisions" est propre et clair.

### Modification de journal
- [x] Lignes T5-T7 complètes (hash, jeux d'essai, relecture croisée).

### Commandes à lancer
```bash
git pull
php bin/init-db.php
composer start
# tester tous les N2-01 à N2-19

# optionnel : vérifier le piège float en PHP (pour répondre à la question)
php -r "var_dump(0.1 + 0.2 == 0.3); var_dump(0.1 + 0.2);"

# si correction
git add public/index.php src/
git commit -m "T7 : corrections après tests niveau 2"
git push

# notes/journaux
git add NOTES.md journal/
git commit -m "T7 : tests niveau 2, notes et journaux"
git push
git log --oneline
```

### Commits à faire (exemples)
- `T7 : corrections après tests niveau 2` (si besoin)
- `T7 : tests niveau 2, notes et journaux`

---

## 13) T8 — Journaux, tag niveau-2, vérification finale

### Modification de code
- [x] Aucune modification T8 (aucun bug final trouvé).

### Modification de NOTES.md
- [x] Vérifier noms/prénoms/numéros étudiant.
- [x] Vérifier lien dépôt.
- [x] Vérifier réponses N1 + N2 complètes.

### Modification de journal
Créer les fichiers depuis les modèles (si pas déjà fait) :

```bash
cp modeles/journal-modele.md journal/journal-ETU<numero-A>.md
cp modeles/journal-ia-modele.md journal/journal-ia-ETU<numero-A>.md
cp modeles/journal-modele.md journal/journal-ETU<numero-B>.md
cp modeles/journal-ia-modele.md journal/journal-ia-ETU<numero-B>.md
```

- [x] Remplir les 4 journaux.
- [x] Chaque journal travail : tâches, hash, jeux d'essai, relecture croisée.
- [x] Chaque journal IA : usages déclarés OU "Aucun usage d'IA".
- [x] Vérifier que les hash correspondent à `git log --oneline`.

### Commandes à lancer
```bash
git pull
git status

# vérifier que vendor/ et data/*.db ne sont pas suivis
git check-ignore vendor data/cantine.db

# ajout journaux/notes finaux
git add NOTES.md journal/
git commit -m "T8 : journaux et notes finales"
git push

# tag niveau 2
git tag niveau-2
git push origin niveau-2

# vérifications finales
git log --oneline --decorate -10
git tag -l
```

### Vérification manuelle finale
- [x] Dépôt public vérifié sans authentification (HTTP 200).
- [x] 1er commit = `projet de départ`.
- [x] Commits des 2 étudiants visibles.
- [ ] Tags `niveau-1` et `niveau-2` visibles (vérifier après création de `niveau-2`).
- [x] `journal/` contient 4 fichiers.
- [x] `NOTES.md` rempli.

### Commit à faire
- `T8 : journaux et notes finales`
- (tag) `niveau-2`

---

## 14) Bonus B1 (optionnel, seulement si N2 terminé)

### Modification de code
Fichier : `public/index.php` (dans `POST /reserver`, **après R4**)

- [ ] Contrôle B1 : même client + période qui se chevauche + réservation confirmée.
- [ ] Comparaison nom insensible à la casse.
- [ ] Chevauchement si : `nouveau_debut <= fin_existante AND debut_existante <= nouveau_fin`.
- [ ] Ignorer les réservations annulées.
- [ ] SQL possible :
```php
$stmt = $pdo->prepare(
    "SELECT id FROM reservations
     WHERE statut = 'confirmee'
       AND LOWER(TRIM(client)) = LOWER(TRIM(:client))
       AND date_debut <= :date_fin
       AND date_fin >= :date_debut
     LIMIT 1"
);
$stmt->execute([
    ':client' => $client,
    ':date_debut' => $dateDebut,
    ':date_fin' => $dateFin,
]);
if ($stmt->fetch()) { /* refus B1 */ }
```
- [ ] Message : `B1 : ...`

### Modification de NOTES.md
- [ ] Ajouter la décision B1 dans "Nos décisions".

### Modification de journal
- [ ] Ajouter une ligne bonus (tests B1-01 à B1-04).

### Commandes à lancer
```bash
git pull
php bin/init-db.php
composer start
# tester B1-01 à B1-04

git add public/index.php NOTES.md journal/
git commit -m "B1 : blocage chevauchement même client"
git push
git log --oneline
```

### Commit à faire
- `B1 : blocage chevauchement même client`

---

## 15) Check-list jeux d'essai (copier/coller mentalement, cocher au fur et à mesure)

### Niveau 1 (date_jour = 2026-03-02)
- [ ] N1-01 R1 nom vide
- [ ] N1-02 R1 nom espaces
- [ ] N1-03 R1 nom 41 caractères
- [ ] N1-04 R1 couverts 0
- [ ] N1-05 R1 couverts 51
- [ ] N1-06 R1 couverts abc
- [ ] N1-07 R1 couverts 12,5
- [ ] N1-08 R1 menu inconnu
- [ ] N1-09 R1 50 couverts accepté
- [ ] N1-10 R2 fin avant début
- [ ] N1-11 R2 2026-02-30 invalide
- [ ] N1-12 R2 format date invalide
- [ ] N1-13 R2 6 jours refus
- [ ] N1-14 R2 5 jours accepté
- [ ] N1-15 R3 début jour même
- [ ] N1-16 R3 début demain
- [ ] N1-17 R3 début dans 2 jours accepté
- [ ] N1-18 R4 110+10=120 accepté
- [ ] N1-19 R4 110+11=121 refus
- [ ] N1-20 R4 période 3 jours juste complet accepté
- [ ] N1-21 R4 période 3 jours un jour dépassé refus
- [ ] N1-22 R4 annulée non comptée accepté
- [ ] N1-23 R4 recouvre plusieurs réservations refus
- [ ] N1-24 R4 période libre accepté

### Niveau 2 prix (date_jour = 2026-03-02)
- [ ] N2-01 60 000 Ar
- [ ] N2-02 90 000 Ar
- [ ] N2-03 30 000 Ar
- [ ] N2-04 33 000 Ar
- [ ] N2-05 5 000 Ar
- [ ] N2-06 297 000 Ar
- [ ] N2-07 270 000 Ar
- [ ] N2-08 425 300 Ar
- [ ] N2-09 467 800 Ar

### Niveau 2 annulation (reset DB avant chaque cas)
- [ ] N2-10 résa 1 -> 648 000 Ar
- [ ] N2-11 résa 6 -> 120 000 Ar
- [ ] N2-12 résa 7 -> 30 000 Ar
- [ ] N2-13 résa 8 -> 27 000 Ar
- [ ] N2-14 résa 2 (date_jour=2026-03-06) -> 202 500 Ar
- [ ] N2-15 résa 3 -> 0 Ar
- [ ] N2-16 résa 9 -> 0 Ar
- [ ] N2-17 résa 5 commencée -> refus R8
- [ ] N2-18 résa 4 annulée -> refus R8
- [ ] N2-19 résa 99 inconnue -> refus R8

### Bonus B1
- [ ] B1-01 chevauchement -> refus B1
- [ ] B1-02 casse différente -> refus B1
- [ ] B1-03 pas de chevauchement -> accepté
- [ ] B1-04 annulée ne bloque pas -> accepté

---

## 16) Aide mémoire rapide (quoi modifier)

### Modification de code (résumé)
- `public/index.php` : ajouter `POST /reserver` + `POST /annuler/@id` + helpers/fonction calcul montant.
- `src/` (optionnel) : classe/fonction de service pour garder `index.php` lisible.

### Modification de NOTES.md (résumé)
- Identité binôme + dépôt.
- "Nos décisions" (où sont R1-R8, choix).
- Réponses questions Niveau 1 (3).
- Réponses questions Niveau 2 (3).

### Modification de journal (résumé)
- `journal/journal-ETU<numero-A>.md`
- `journal/journal-ia-ETU<numero-A>.md`
- `journal/journal-ETU<numero-B>.md`
- `journal/journal-ia-ETU<numero-B>.md`
- Chaque tâche = date, hash, jeux d'essai, relecture.

### Commandes à lancer (résumé)
```bash
composer install
php bin/init-db.php
composer start

git pull
git add .
git commit -m "Tn : ..."
git push
git log --oneline

git tag niveau-1
git push origin niveau-1
git tag niveau-2
git push origin niveau-2
```

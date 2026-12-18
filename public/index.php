<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;

Flight::set('flight.views.path', __DIR__ . '/../views');

// ── accueil ───────────────────────────────────────────────────────────────────────────
// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});

// ── reservation ───────────────────────────────────────────────────────────────────────────
Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();
    $donnees = Flight::request()->data->getData();

    $client = trim((string) ($donnees['client'] ?? ''));
    $menu = (string) ($donnees['menu'] ?? '');

    $couverts = (string) ($donnees['couverts'] ?? '');
    $dateDebut = (string) ($donnees['date_debut'] ?? '');
    $dateFin = (string) ($donnees['date_fin'] ?? '');
    $dateJour = (string) ($donnees['date_jour'] ?? '2026-03-02');

    $erreurR1 = null;
    $couvertsNombre = null;

    if ($client === '' || mb_strlen($client, 'UTF-8') > 40) {
        $erreurR1 = 'R1 : le nom du client doit contenir entre 1 et 40 caractères';
    } elseif (!preg_match('/^[0-9]+$/', $couverts)) {
        $erreurR1 = 'R1 : le nombre de couverts doit être un entier (chiffres uniquement)';
    } else {
        $couvertsNombre = (int) $couverts;
        if ($couvertsNombre < 1 || $couvertsNombre > 50) {
            $erreurR1 = 'R1 : le nombre de couverts doit être entre 1 et 50';
        }
    }

    $prixMenu = false;
    if ($erreurR1 === null) {
        $stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
        $stmt->execute([':code' => $menu]);
        $prixMenu = $stmt->fetchColumn();
        if ($prixMenu === false) {
            $erreurR1 = 'R1 : menu inconnu';
        }
    }

    if ($erreurR1 !== null) {
        Flight::render('accueil', [
            'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
            'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
            'message' => $erreurR1,
            'type' => 'erreur',
            'saisie' => $donnees,
            'dateJour' => $dateJour,
        ]);
        return;
    }

    $erreurR2 = null;
    $debut = null;
    $fin = null;
    $nbJours = null;
    $dateJourDt = null;

    $dDebut = DateTime::createFromFormat('!Y-m-d', $dateDebut);
    $dFin = DateTime::createFromFormat('!Y-m-d', $dateFin);
    $dJour = DateTime::createFromFormat('!Y-m-d', $dateJour);

    $debutValide = $dDebut !== false && $dDebut->format('Y-m-d') === $dateDebut;
    $finValide = $dFin !== false && $dFin->format('Y-m-d') === $dateFin;
    $jourValide = $dJour !== false && $dJour->format('Y-m-d') === $dateJour;

    if (!$debutValide || !$finValide) {
        $erreurR2 = 'R2 : les dates de réservation doivent être valides (format AAAA-MM-JJ)';
    } elseif (!$jourValide) {
        $erreurR2 = 'R2 : la date du jour est invalide (format AAAA-MM-JJ)';
    } else {
        $debut = new DateTime($dateDebut);
        $fin = new DateTime($dateFin);
        $dateJourDt = new DateTime($dateJour);
        $nbJours = (int) $debut->diff($fin)->format('%r%a') + 1;

        if ($dateFin < $dateDebut) {
            $erreurR2 = 'R2 : la date de fin doit être supérieure ou égale à la date de début';
        } elseif ($nbJours > 5) {
            $erreurR2 = 'R2 : la durée de réservation ne doit pas dépasser 5 jours';
        }
    }

    if ($erreurR2 !== null) {
        Flight::render('accueil', [
            'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
            'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
            'message' => $erreurR2,
            'type' => 'erreur',
            'saisie' => $donnees,
            'dateJour' => $dateJour,
        ]);
        return;
    }

    // R3 : le premier repas doit être prévu au moins deux jours à l'avance.
    $jour = new DateTime($dateJour);
    $debut = new DateTime($dateDebut);
    $ecartDebut = (int) $jour->diff($debut)->format('%r%a');

    if ($ecartDebut < 2) {
        Flight::render('accueil', [
            'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
            'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
            'message' => 'R3 : le premier jour doit être prévu au moins 2 jours après la date du jour',
            'type' => 'erreur',
            'saisie' => $donnees,
            'dateJour' => $dateJour,
        ]);
        return;
    }

    // R4 : vérifier la capacité pour chaque jour, en excluant les annulations.
    $stmtDisponibilite = $pdo->prepare(
        "SELECT COALESCE(SUM(couverts), 0)
         FROM reservations
         WHERE statut = 'confirmee'
           AND date_debut <= :jour
           AND date_fin >= :jour"
    );
    $jourCourant = clone $debut;
    while ($jourCourant <= $fin) {
        $jourTexte = $jourCourant->format('Y-m-d');
        $stmtDisponibilite->execute([':jour' => $jourTexte]);
        $deja = (int) $stmtDisponibilite->fetchColumn();

        if ($deja + $couvertsNombre > 120) {
            Flight::render('accueil', [
                'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
                'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
                'message' => 'R4 : capacité dépassée le ' . $jourTexte . ' (maximum 120 couverts par jour)',
                'type' => 'erreur',
                'saisie' => $donnees,
                'dateJour' => $dateJour,
            ]);
            return;
        }

        $jourCourant->modify('+1 day');
    }

    // En T3, le montant reste à 0 ; il sera calculé en T5.
    $stmtInsertion = $pdo->prepare(
        "INSERT INTO reservations
            (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation, date_annulation, remboursement)
         VALUES
            (:client, :menu, :couverts, :date_debut, :date_fin, :montant, 'confirmee', :date_reservation, NULL, 0)"
    );
    $stmtInsertion->execute([
        ':client' => $client,
        ':menu' => $menu,
        ':couverts' => $couvertsNombre,
        ':date_debut' => $dateDebut,
        ':date_fin' => $dateFin,
        ':montant' => 0,
        ':date_reservation' => $dateJour,
    ]);

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => 'Réservation confirmée avec succès.',
        'type' => 'succes',
        'saisie' => [],
        'dateJour' => $dateJour,
    ]);
});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).
Flight::start();

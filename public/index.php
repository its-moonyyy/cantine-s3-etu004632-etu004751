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

    // TODO T3 / T5 : contrôles R3..R4 puis calcul montant
    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => 'R3 : TODO - contrôles à implémenter',
        'type' => 'erreur',
        'saisie' => $donnees,
        'dateJour' => $dateJour,
    ]);
});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).
Flight::start();

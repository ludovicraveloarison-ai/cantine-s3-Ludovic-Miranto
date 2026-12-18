<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\Disponibilite;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,
        'type' => 'succes',
        'saisie' => [],
        'dateJour' => '2026-03-02',
    ]);
});

//T1 + T2
Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();

    $client = trim($_POST['client'] ?? '');
    $menu = $_POST['menu'] ?? '';
    $couverts = $_POST['couverts'] ?? '';
    $date_debut = $_POST['date_debut'] ?? '';
    $date_fin = $_POST['date_fin'] ?? '';
    $date_jour = $_POST['date_jour'] ?? '';

    //R1
    if (strlen($client) < 1 || strlen($client) > 40) {
        $message = 'R1 : Le nom doit contenir entre 1 et 40 caractères.';
    } elseif (filter_var($couverts, FILTER_VALIDATE_INT) === false || $couverts < 1 || $couverts > 50) {
        $message = 'R1 : Le nombre de couverts doit être entre 1 et 50.';
    } elseif (!$pdo->query("SELECT code FROM menus WHERE code = " . $pdo->quote($menu))->fetch()) {
        $message = 'R1 : Le menu sélectionné est invalide.';
    }

    //R2
    elseif (
        !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_debut) ||
        !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_fin) ||
        !checkdate((int)substr($date_debut, 5, 2), (int)substr($date_debut, 8, 2), (int)substr($date_debut, 0, 4)) ||
        !checkdate((int)substr($date_fin, 5, 2), (int)substr($date_fin, 8, 2), (int)substr($date_fin, 0, 4))
    ) {
        $message = 'R2 : Les dates doivent être des dates valides au format AAAA-MM-JJ.';
    } elseif ($date_fin < $date_debut) {
        $message = 'R2 : La date de fin doit être après la date de début.';
    } elseif (strtotime($date_fin) - strtotime($date_debut) > 4 * 86400) {
        $message = 'R2 : La réservation ne peut pas dépasser 5 jours.';
    }

    // R3 et R4
    if (!isset($message)) {
        $erreurDispo = Disponibilite::verifierR3EtR4(
            $pdo,
            $date_debut,
            $date_fin,
            (int) $couverts,
            $date_jour
        );
        if ($erreurDispo !== null) {
            $message = $erreurDispo;
        }
    }

    // Enregistrement si aucune erreur
    if (isset($message)) {
        $type = 'erreur';
    } else {
        $montant = 0;

        $stmt = $pdo->prepare(
            'INSERT INTO reservations
            (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );

        $stmt->execute([
            $client, $menu, $couverts, $date_debut,
            $date_fin, $montant, 'confirmee', $date_jour
        ]);

        $message = 'Réservation enregistrée avec succès !';
        $type = 'succes';
    }
    
    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => [],
        'dateJour' => $date_jour,
    ]);
});
Flight::start();
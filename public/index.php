<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\ValidationSaisie;

Flight::set('flight.views.path', __DIR__ . '/../views');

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

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).

function afficherAccueil(string $message, string $type, array $saisie, string $dateJour): void
{
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => $saisie,
        'dateJour' => $dateJour,
    ]);
}

Flight::route('POST /reserver', function () {
    $data = Flight::request()->data;

    $saisie = [
        'client'     => (string) ($data->client ?? ''),
        'menu'       => (string) ($data->menu ?? ''),
        'couverts'   => (string) ($data->couverts ?? ''),
        'date_debut' => (string) ($data->date_debut ?? ''),
        'date_fin'   => (string) ($data->date_fin ?? ''),
        'date_jour'  => (string) ($data->date_jour ?? ''),
    ];
    $dateJour = $saisie['date_jour'];

    $pdo = Database::connexion();

    // Contrôles dans l'ordre : R1, puis R2 (R3 et R4 seront ajoutés ici par B).
    // Le premier refus s'affiche seul et rien n'est enregistré.
    $erreur = ValidationSaisie::verifierR1($pdo, $saisie['client'], $saisie['couverts'], $saisie['menu'])
        ?? ValidationSaisie::verifierR2($saisie['date_debut'], $saisie['date_fin']);

    if ($erreur !== null) {
        afficherAccueil($erreur, 'erreur', $saisie, $dateJour);
        return;
    }

    $stmt = $pdo->prepare(
        "INSERT INTO reservations
            (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
         VALUES (?, ?, ?, ?, ?, 0, 'confirmee', ?)"
    );
    $stmt->execute([
        trim($saisie['client']),
        $saisie['menu'],
        (int) $saisie['couverts'],
        $saisie['date_debut'],
        $saisie['date_fin'],
        $dateJour,
    ]);

    afficherAccueil('Réservation enregistrée.', 'succes', [], $dateJour);
});

Flight::start();
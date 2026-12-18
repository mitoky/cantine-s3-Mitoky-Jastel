<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Annulation;
use App\Database;
use App\ValidationSaisie;
use App\Disponibilite;
use App\Tarification;

Flight::set('flight.views.path', __DIR__ . '/../views');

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

    $erreur = ValidationSaisie::verifierR1($pdo, $saisie['client'], $saisie['couverts'], $saisie['menu'])
        ?? ValidationSaisie::verifierR2($saisie['date_debut'], $saisie['date_fin']);

    if ($erreur !== null) {
        afficherAccueil($erreur, 'erreur', $saisie, $dateJour);
        return;
    }

    if (!Disponibilite::delaiRespecte($dateJour, $saisie['date_debut'])) {
        afficherAccueil('R3 : la réservation doit commencer au moins 2 jours après la date du jour.', 'erreur', $saisie, $dateJour);
        return;
    }

    $complet = Disponibilite::jourComplet($pdo, $saisie['date_debut'], $saisie['date_fin'], (int) $saisie['couverts']);
    if ($complet !== null) {
        afficherAccueil("R4 : plus assez de places le $complet (120 couverts maximum par jour).", 'erreur', $saisie, $dateJour);
        return;
    }

    $stmtPrix = $pdo->prepare('SELECT prix FROM menus WHERE code = ?');
    $stmtPrix->execute([$saisie['menu']]);
    $prix = (int) $stmtPrix->fetchColumn();

    $montant = Tarification::calculerMontant(
        $prix,
        (int) $saisie['couverts'],
        $saisie['date_debut'],
        $saisie['date_fin'],
        $dateJour
    );

    $stmt = $pdo->prepare(
        "INSERT INTO reservations
            (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
         VALUES (?, ?, ?, ?, ?, ?, 'confirmee', ?)"
    );
    $stmt->execute([
        trim($saisie['client']),
        $saisie['menu'],
        (int) $saisie['couverts'],
        $saisie['date_debut'],
        $saisie['date_fin'],
        $montant,
        $dateJour,
    ]);

       afficherAccueil('Réservation enregistrée. Montant : ' . number_format($montant, 0, '', ' ') . ' Ar.', 'succes', [], $dateJour);
});

Flight::route('POST /annuler/@id', function (string $id) {
    $data = Flight::request()->data;
    $dateJour = (string) ($data->date_jour ?? '');

    [$accepte, $message] = Annulation::annuler(Database::connexion(), $id, $dateJour);

    afficherAccueil($message, $accepte ? 'succes' : 'erreur', [], $dateJour);
});

Flight::start();
<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Annulation;
use App\Database;
use App\Reservations;

Flight::set('flight.views.path', __DIR__ . '/../views');

function afficherAccueil(?string $message = null, string $type = 'succes', array $saisie = [], string $dateJour = '2026-03-02'): void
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

Flight::route('GET /', function () {
    afficherAccueil();
});

Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();
    $saisie = [
        'client' => (string) ($donnees['client'] ?? ''),
        'menu' => (string) ($donnees['menu'] ?? ''),
        'couverts' => (string) ($donnees['couverts'] ?? ''),
        'date_debut' => (string) ($donnees['date_debut'] ?? ''),
        'date_fin' => (string) ($donnees['date_fin'] ?? ''),
    ];
    $dateJour = (string) ($donnees['date_jour'] ?? '2026-03-02');
    $pdo = Database::connexion();

    $erreur = Reservations::valider($pdo, $saisie, $dateJour);
    if ($erreur !== null) {
        afficherAccueil($erreur, 'erreur', $saisie, $dateJour);
        return;
    }

    $montant = Reservations::enregistrer($pdo, $saisie, $dateJour);
    afficherAccueil(
        'Réservation enregistrée. Montant à payer : ' . number_format($montant, 0, '', ' ') . ' Ar.',
        'succes',
        [],
        $dateJour
    );
});

Flight::route('POST /annuler/@id', function (string $id) {
    $donnees = Flight::request()->data->getData();
    $dateJour = (string) ($donnees['date_jour'] ?? '2026-03-02');

    $resultat = Annulation::annuler(Database::connexion(), $id, $dateJour);
    afficherAccueil($resultat['message'], $resultat['ok'] ? 'succes' : 'erreur', [], $dateJour);
});

Flight::start();

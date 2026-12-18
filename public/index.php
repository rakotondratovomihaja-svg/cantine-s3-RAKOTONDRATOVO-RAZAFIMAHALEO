<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;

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

Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();
    $client = trim($_POST['client'] ?? '');
    $menu = $_POST['menu'] ?? '';
    $couvertsTexte = trim($_POST['couverts'] ?? '');
    $dateDebutTexte = $_POST['date_debut'] ?? '';
    $dateFinTexte = $_POST['date_fin'] ?? '';
    $dateJour = $_POST['date_jour'] ?? '';
    $saisie = [
        'client' => $_POST['client'] ?? '',
        'menu' => $menu,
        'couverts' => $_POST['couverts'] ?? '',
        'date_debut' => $dateDebutTexte,
        'date_fin' => $dateFinTexte,
    ];

    $message = '';
    $type = 'erreur';
});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).

Flight::start();

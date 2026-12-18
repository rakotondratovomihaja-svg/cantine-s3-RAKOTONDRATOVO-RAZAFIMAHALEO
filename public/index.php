<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\ControleR3R4;
use App\CalculMontant;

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


    // R1 : vérifier le nom, les couverts et le menu.
    $requeteMenu = $pdo->prepare(
        'SELECT prix FROM menus WHERE code = ?'
    );

    $requeteMenu->execute([$menu]);

    $prixCouvert = $requeteMenu->fetchColumn();

    $couvertsValides = ctype_digit($couvertsTexte)
        && (int) $couvertsTexte >= 1
        && (int) $couvertsTexte <= 50;

    if (
        mb_strlen($client) < 1
        || mb_strlen($client) > 40
        || !$couvertsValides
        || $prixCouvert === false
    ) {
        $message = 'R1 : nom, couverts ou menu invalide.';
    }


    // R2 : vérifier le format, la réalité et la durée des dates.
    if ($message === '') {
        $dateDebut = DateTime::createFromFormat('!Y-m-d', $dateDebutTexte);
        $erreursDebut = DateTime::getLastErrors();
        $dateFin = DateTime::createFromFormat('!Y-m-d', $dateFinTexte);
        $erreursFin = DateTime::getLastErrors();

        if (
            $dateDebut === false
            || $dateFin === false
            || ($erreursDebut !== false && ($erreursDebut['warning_count'] > 0 || $erreursDebut['error_count'] > 0))
            || ($erreursFin !== false && ($erreursFin['warning_count'] > 0 || $erreursFin['error_count'] > 0))
            || ($dateDebut !== false && $dateDebut->format('Y-m-d') !== $dateDebutTexte)
            || ($dateFin !== false && $dateFin->format('Y-m-d') !== $dateFinTexte)
            || ($dateDebut !== false && $dateFin !== false && $dateFin < $dateDebut)
        ) {
            $message = 'R2 : dates invalides ou date de fin avant la date de début.';
        } elseif ($dateDebut->diff($dateFin)->days + 1 > 5) {
            $message = 'R2 : la réservation ne peut pas dépasser 5 jours.';
        }
    }

    // R3 : vérifier le délai minimum de préparation.
    if ($message === '') {

        if (
            !ControleR3R4::verifierDelaiPreparation(
                $dateJour,
                $dateDebutTexte
            )
        ) {
            $message = 'R3 : le premier jour doit être au moins 2 jours après la date du jour.';
        }
    }

    // R4 : vérifier la disponibilité des couverts.
    if ($message === '') {

        if (
            !ControleR3R4::verifierDisponibilite(
                $pdo,
                $dateDebutTexte,
                $dateFinTexte,
                (int) $couvertsTexte
            )
        ) {
            $message = 'R4 : la capacité maximale de 120 couverts par jour serait dépassée.';
        }
    }



    if ($message === '') {

        // Calculer le montant avec R5, R6 et R7.
        $montant = CalculMontant::calculerMontant(
            (int) $couvertsTexte,
            (int) $prixCouvert,
            $dateJour,
            $dateDebutTexte,
            $dateFinTexte
        );

        // Enregistrer la réservation avec le montant calculé.
        $enregistrer = $pdo->prepare(
            "INSERT INTO reservations
                (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
            VALUES
                (:client, :menu, :couverts, :date_debut, :date_fin, :montant, 'confirmee', :date_reservation)"
        );

        $enregistrer->execute([
            'client' => $client,
            'menu' => $menu,
            'couverts' => (int) $couvertsTexte,
            'date_debut' => $dateDebutTexte,
            'date_fin' => $dateFinTexte,
            'montant' => $montant,
            'date_reservation' => $dateJour,
        ]);

        // Afficher le montant calculé.
        $message = 'Réservation confirmée. Montant : '
            . number_format($montant, 0, ',', ' ') . ' Ar.';

        $type = 'succes';
    }


    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => $saisie,
        'dateJour' => $dateJour,
    ]);
});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).

Flight::start();

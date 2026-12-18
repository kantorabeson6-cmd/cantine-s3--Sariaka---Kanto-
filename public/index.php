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
        'message' => null,
        'type' => 'succes',
        'saisie' => [],
        'dateJour' => '2026-03-02',
    ]);
});

// Route pour traiter une réservation.
Flight::route('POST /reserver', function () {

    $donnees = Flight::request()->data;

    $client = trim($donnees->client);
    $menu = $donnees->menu;
    $couverts = $donnees->couverts;
    $dateDebut = $donnees->date_debut;
    $dateFin = $donnees->date_fin;
    $dateJour = $donnees->date_jour;

    $pdo = Database::connexion();

    // Récupération des menus et des réservations.
    $menus = $pdo->query(
        'SELECT code, libelle, prix FROM menus ORDER BY prix'
    )->fetchAll();

    $message = null;
    $erreur = null;
    $numeroRegle = 0;
    $type = 'succes';

    // R1 : vérification du nom du client.
    if ($client === '' || strlen($client) > 40) {
        $erreur = "R1 : Le nom du client doit contenir entre 1 et 40 caractères.";
    }

    // R1 : vérification du nombre de couverts.
    if ($erreur === null) {
        if (!ctype_digit((string) $couverts) || (int) $couverts < 1 || (int) $couverts > 50) {
            $erreur = "R1 : Le nombre de couverts doit être compris entre 1 et 50.";
        }
    }

    // R1 : vérification de l'existence du menu.
    if ($erreur === null) {
        $menuExiste = false;

        foreach ($menus as $m) {
            if ($m['code'] === $menu) {
                $menuExiste = true;
            }
        }

        if (!$menuExiste) {
            $erreur = "R1 : Le menu sélectionné n'existe pas.";
        }
    }

    // R2 : vérification du format des dates.
if ($erreur === null) {
    if (
        !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateDebut) ||
        !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFin)
    ) {
        $erreur = "R2 : Les dates doivent respecter le format AAAA-MM-JJ.";
    }
}

// R2 : vérification de l'existence réelle des dates.
if ($erreur === null) {
    $debut = DateTime::createFromFormat('!Y-m-d', $dateDebut);
    $fin = DateTime::createFromFormat('!Y-m-d', $dateFin);

    if (
        !$debut ||
        !$fin ||
        $debut->format('Y-m-d') !== $dateDebut ||
        $fin->format('Y-m-d') !== $dateFin
    ) {
        $erreur = "R2 : Une ou plusieurs dates sont invalides.";
    }
}

// R2 : la date de fin doit être supérieure ou égale à la date de début.
if ($erreur === null) {
    if ($fin < $debut) {
        $erreur = "R2 : La date de fin ne peut pas être avant la date de début.";
    }
}

// R2 : la durée maximale est de 5 jours inclusifs.
if ($erreur === null) {
    $duree = $debut->diff($fin)->days + 1;

    if ($duree > 5) {
        $erreur = "R2 : La réservation ne peut pas dépasser 5 jours.";
    }
}

    // Affichage du résultat des contrôles.
if ($erreur !== null) {
    $message = $erreur;
    $type = 'erreur';
} else {
    $requete = $pdo->prepare(
        'INSERT INTO reservations (
            client,
            menu,
            couverts,
            date_debut,
            date_fin,
            montant,
            statut,
            date_reservation,
            date_annulation,
            remboursement
        ) VALUES (?, ?, ?, ?, ?, 0, ?, ?, NULL, 0)'
    );

    $requete->execute([
        $client,
        $menu,
        (int) $couverts,
        $dateDebut,
        $dateFin,
        'confirmee',
        $dateJour
    ]);

    $message = "Réservation enregistrée avec succès.";
    $type = 'succes';
}

    // Conservation des valeurs du formulaire.
    $saisie = [
        'client' => $client,
        'menu' => $menu,
        'couverts' => $couverts,
        'date_debut' => $dateDebut,
        'date_fin' => $dateFin
    ];

    // Récupération des réservations.
    $reservations = $pdo->query(
        'SELECT * FROM reservations ORDER BY date_debut, id'
    )->fetchAll();

    // Affichage de la page.
    Flight::render('accueil', [
        'reservations' => $reservations,
        'menus' => $menus,
        'message' => $message,
        'type' => $type,
        'saisie' => $saisie,
        'dateJour' => $dateJour
    ]);
});

Flight::start();

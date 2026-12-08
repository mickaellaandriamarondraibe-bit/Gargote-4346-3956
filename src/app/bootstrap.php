<?php

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/models/Client.php';
require_once __DIR__ . '/controllers/HomeController.php';
require_once __DIR__ . '/controllers/ClientController.php';

// Enregistrer la connexion dans Flight.
// Flight::db() permettra ensuite de récupérer cette connexion.
Flight::register('db', 'PDO', [
    'sqlite:' . DB_PATH,
    null,
    null,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
], function ($db) {
    // Charger le schéma au premier lancement si la table principale est absente.
    $tableExiste = $db->query(
        "SELECT name
         FROM sqlite_master
         WHERE type = 'table'
         AND name = 'client'"
    )->fetch();

    if (!$tableExiste) {
        $sql = file_get_contents(__DIR__ . '/../database/schema.sql');
        $db->exec($sql);
    }
});

// Dossier contenant les vues.
Flight::set('flight.views.path', __DIR__ . '/views');

// Réponse lorsqu'aucune route ne correspond.
Flight::map('notFound', function () {
    Flight::json([
        'erreur' => 'Ressource inconnue'
    ], 404);
});

require_once __DIR__ . '/routes.php';

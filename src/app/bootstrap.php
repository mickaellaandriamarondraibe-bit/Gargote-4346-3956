<?php

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/config/services.php';
require_once __DIR__ . '/models/Client.php';
require_once __DIR__ . '/controllers/HomeController.php';
require_once __DIR__ . '/controllers/ClientController.php';

// Dossier contenant les vues.
Flight::set('flight.views.path', __DIR__ . '/views');

// Réponse lorsqu'aucune route ne correspond.
Flight::map('notFound', function () {
    Flight::json([
        'erreur' => 'Ressource inconnue'
    ], 404);
});

require_once __DIR__ . '/routes.php';

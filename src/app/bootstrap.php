<?php

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/config/services.php';
require_once __DIR__ . '/security/Csrf.php';
require_once __DIR__ . '/middlewares/Autorisation.php';
require_once __DIR__ . '/repositories/User.php';
require_once __DIR__ . '/repositories/Client.php';
require_once __DIR__ . '/repositories/Category.php';
require_once __DIR__ . '/repositories/Product.php';
require_once __DIR__ . '/controllers/HomeController.php';
require_once __DIR__ . '/controllers/Authentification.php';
require_once __DIR__ . '/controllers/ClientController.php';
require_once __DIR__ . '/controllers/ProductController.php';

// Dossier contenant les vues.
Flight::set('flight.views.path', __DIR__ . '/views');

// Réponse lorsqu'aucune route ne correspond.
Flight::map('notFound', function () {
    Flight::response()->status(404);
    Flight::render('erreurs/404');
});

require_once __DIR__ . '/routes.php';

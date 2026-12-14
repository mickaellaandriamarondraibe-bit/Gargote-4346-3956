<?php

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/config/services.php';
require_once __DIR__ . '/security/Csrf.php';
require_once __DIR__ . '/security/EnvoiUnique.php';
require_once __DIR__ . '/middlewares/Autorisation.php';
require_once __DIR__ . '/repositories/User.php';
require_once __DIR__ . '/repositories/PasswordResetRepository.php';
require_once __DIR__ . '/services/EmailSimulator.php';
require_once __DIR__ . '/repositories/Client.php';
require_once __DIR__ . '/repositories/Category.php';
require_once __DIR__ . '/repositories/Product.php';
require_once __DIR__ . '/repositories/Journal.php';
require_once __DIR__ . '/repositories/EmailVerificationRepository.php';
require_once __DIR__ . '/controllers/VerificationEmailController.php';
require_once __DIR__ . '/controllers/HomeController.php';
require_once __DIR__ . '/controllers/Authentification.php';
require_once __DIR__ . '/controllers/ClientController.php';
require_once __DIR__ . '/controllers/ProductController.php';
require_once __DIR__ . '/repositories/Preference.php';
require_once __DIR__ . '/i18n/Langue.php';
require_once __DIR__ . '/services/Notifications.php';

// Dossier contenant les vues.
Flight::set('flight.views.path', __DIR__ . '/views');

// Réponse lorsqu'aucune route ne correspond.
Flight::map('notFound', function () {
    Flight::response()->status(404);
    Flight::render('erreurs/404');
});

// Erreur inattendue : détail dans le journal du serveur, page simple pour l'utilisateur.
Flight::map('error', function (Throwable $erreur) {
    error_log($erreur->getMessage() . "\n" . $erreur->getTraceAsString());
    $page = Flight::view()->fetch('erreurs/500');
    Flight::response()->clearBody()->status(500)->write($page)->send();
});

Autorisation::rafraichirRole();

require_once __DIR__ . '/routes.php';

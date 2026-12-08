<?php


$repository = new FormationRepository(Flight::db());
$controller = new FormationController($repository);

// Page d'accueil.
Flight::route('GET /', function () {
    Flight::render('home');
});

Flight::route('GET /index.html', function () {
    Flight::render('home');
});

Flight::route('HEAD /api/formations', [
    $controller,
    'methodNotAllowed'
]);

Flight::route('HEAD /api/formations/@id', [
    $controller,
    'methodNotAllowed'
]);

// Liste des formations.
Flight::route('GET /api/formations', [
    $controller,
    'index'
]);

Flight::route('GET /api/formations/@id', [
    $controller,
    'show'
]);
Flight::route('/api/formations', [
    $controller,
    'methodNotAllowed'
]);

Flight::route('/api/formations/@id', [
    $controller,
    'methodNotAllowed'
]);
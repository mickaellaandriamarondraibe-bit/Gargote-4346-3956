<?php

$homeController = new HomeController();
$authentification = new Authentification(
    new UserRepository(Flight::db())
);

Flight::route('GET /', [$homeController, 'index']);

Flight::route('GET /inscription',[$authentification, 'afficherInscription']);

Flight::route('POST /inscription',[$authentification, 'inscrire']);

Flight::route('GET /connexion', [$authentification, 'afficherConnexion']);

Flight::route('POST /connexion', [$authentification, 'connecter']);

Flight::route('POST /deconnexion', function () use ($authentification) {
    if (Autorisation::roles(['utilisateur', 'gestionnaire', 'administrateur'])) {
        $authentification->deconnecter();
    }
});

Flight::route('GET /espace', function () {
    if (Autorisation::roles(['utilisateur', 'gestionnaire', 'administrateur'])) {
        Flight::render('espace', [
            'titre' => 'Espace utilisateur',
            'message' => 'Cette page est réservée aux utilisateurs connectés.'
        ]);
    }
});

Flight::route('GET /gestion', function () {
    if (Autorisation::roles(['gestionnaire', 'administrateur'])) {
        Flight::render('espace', [
            'titre' => 'Espace gestionnaire',
            'message' => 'Cette page est réservée à la gestion de la gargote.'
        ]);
    }
});

Flight::route('GET /administration', function () {
    if (Autorisation::roles(['administrateur'])) {
        Flight::render('espace', [
            'titre' => 'Administration',
            'message' => 'Cette page est réservée aux administrateurs.'
        ]);
    }
});

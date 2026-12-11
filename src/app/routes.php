<?php

$homeController = new HomeController();
$authentification = new Authentification(
    new UserRepository(Flight::db())
);
$clientController = new ClientController();

Flight::route('GET /', [$homeController, 'index']);

Flight::route('GET /inscription', [$authentification, 'afficherInscription']);
Flight::route('POST /inscription', [$authentification, 'inscrire']);
Flight::route('GET /connexion', [$authentification, 'afficherConnexion']);
Flight::route('POST /connexion', [$authentification, 'connecter']);

Flight::route('POST /deconnexion', function () use ($authentification) {
    if (!Csrf::verifier($_POST['_csrf'] ?? null)) {
        Flight::response()->status(403);
        Flight::render('erreurs/403', [
            'message' => 'Le formulaire a expiré ou n’est plus valide.'
        ]);
        return;
    }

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

Flight::route('GET /clients', [$clientController, 'index']);
Flight::route('GET /clients/nouveau', [$clientController, 'nouveau']);
Flight::route('POST /clients/nouveau', [$clientController, 'creer']);
Flight::route('GET /clients/@id/modifier', [$clientController, 'modifierFormulaire']);
Flight::route('POST /clients/@id/modifier', [$clientController, 'modifier']);
Flight::route('GET /clients/@id/supprimer', [$clientController, 'confirmerSuppression']);
Flight::route('POST /clients/@id/supprimer', [$clientController, 'supprimer']);
Flight::route('GET /clients/@id', [$clientController, 'show']);

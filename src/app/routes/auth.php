<?php

// Inscription, connexion et déconnexion.
$authentification = new Authentification(
    new UserRepository(Flight::db())
);

Flight::route('GET /inscription', [$authentification, 'afficherInscription']);
Flight::route('POST /inscription', [$authentification, 'inscrire']);
Flight::route('GET /connexion', [$authentification, 'afficherConnexion']);
Flight::route('POST /connexion', [$authentification, 'connecter']);
Flight::route('GET /reset', [$authentification, 'afficherReset']);
Flight::route('POST /reset', [$authentification, 'resetMotDePasse']);

Flight::route('GET /reset/@token', [$authentification, 'afficherNouveauMotDePasse']);
Flight::route('POST /reset/@token', [$authentification, 'enregistrerNouveauMotDePasse']);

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

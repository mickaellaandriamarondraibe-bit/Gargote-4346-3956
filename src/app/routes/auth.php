<?php

// Inscription, connexion et déconnexion.
$authentification = new Authentification(
    new UserRepository(Flight::db())
);

Flight::route('GET /inscription', [$authentification, 'afficherInscription']);
Flight::route('POST /inscription', [$authentification, 'inscrire']);
Flight::route('GET /connexion', [$authentification, 'afficherConnexion']);
Flight::route('POST /connexion', [$authentification, 'connecter']);

$verificationEmail = new VerificationEmailController(
    new UserRepository(Flight::db()),
    new EmailVerificationRepository(Flight::db())
);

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

Flight::route('GET /verification', [
    $verificationEmail,
    'afficher'
]);

Flight::route('POST /verification/renvoyer', [
    $verificationEmail,
    'renvoyer'
]);

Flight::route('GET /verification/confirmer/@token', [
    $verificationEmail,
    'confirmer'
]);

Flight::route('POST /profil/email', [
    $verificationEmail,
    'demanderChangementEmail'
]);

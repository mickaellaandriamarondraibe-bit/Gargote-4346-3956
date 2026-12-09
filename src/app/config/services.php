<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!is_file(DB_PATH)) {
    throw new RuntimeException(
        'Base SQLite introuvable. Exécutez schema.sql puis seed.sql.'
    );
}

// Enregistrer la connexion PDO dans Flight.
// Flight::db() permet de réutiliser la même connexion dans l'application.
Flight::register('db', 'PDO', [
    'sqlite:' . DB_PATH,
    null,
    null,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
], function (PDO $db): void {
    // SQLite doit activer les clés étrangères pour chaque connexion.
    $db->exec('PRAGMA foreign_keys = ON');
});

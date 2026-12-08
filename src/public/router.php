<?php

$chemin = rawurldecode(
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/'
);

$fichier = realpath(__DIR__ . $chemin);
$racine = realpath(__DIR__) . DIRECTORY_SEPARATOR;

// Laisser PHP servir directement les fichiers CSS et JavaScript.
if (
    $fichier !== false
    && strpos($fichier, $racine) === 0
    && is_file($fichier)
) {
    return false;
}

// Toutes les autres requêtes passent par Flight.
require __DIR__ . '/index.php';
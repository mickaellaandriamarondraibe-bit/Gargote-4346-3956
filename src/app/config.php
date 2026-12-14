<?php
// GARGOTE_DB permet aux tests (tests/parcours.php) d'utiliser une base temporaire.
define('DB_PATH', getenv('GARGOTE_DB') ?: __DIR__ . '/../database/data.sqlite');

// Boîte e-mail de démonstration : le dernier e-mail simulé s'affiche sur la page, sous le menu,
// seulement si la page est ouverte depuis la machine elle-même (127.0.0.1 ou localhost).
// Pour la couper : lancer le serveur avec GARGOTE_EMAILS_VISIBLES=0.
define('BOITE_EMAIL_DEMO', getenv('GARGOTE_EMAILS_VISIBLES') !== '0');

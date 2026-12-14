<?php
// GARGOTE_DB permet aux tests (tests/parcours.php) d'utiliser une base temporaire.
define('DB_PATH', getenv('GARGOTE_DB') ?: __DIR__ . '/../database/data.sqlite');

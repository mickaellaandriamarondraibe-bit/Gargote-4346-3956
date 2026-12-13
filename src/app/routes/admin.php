<?php

// Administration (niveau 3, étape 3). Réservé à l'administrateur.

require_once __DIR__ . '/../repositories/Administration.php';
require_once __DIR__ . '/../controllers/AdminController.php';

$admin = new AdminController();
Flight::route('GET /admin/utilisateurs', [$admin, 'utilisateurs']);
Flight::route('POST /admin/utilisateurs/@id/role', [$admin, 'changerRole']);
Flight::route('GET /admin/journal', [$admin, 'journal']);

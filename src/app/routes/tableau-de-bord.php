<?php

// Tableau de bord (niveau 2, étape 6).
// Les routes de cette partie s’écrivent uniquement dans ce fichier.

require_once __DIR__ . '/../repositories/TableauDeBord.php';
require_once __DIR__ . '/../controllers/TableauDeBordController.php';

Flight::route('GET /tableau-de-bord', [new TableauDeBordController(), 'index']);

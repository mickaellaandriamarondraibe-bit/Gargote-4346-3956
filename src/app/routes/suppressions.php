<?php

require_once __DIR__ . '/../repositories/Suppression.php';
require_once __DIR__ . '/../controllers/SuppressionController.php';

$suppressions = new SuppressionController();
Flight::route('GET /suppressions', [$suppressions, 'index']);
Flight::route('GET /corbeille', [$suppressions, 'corbeille']);
Flight::route('POST /corbeille/@type/@id/restaurer', [$suppressions, 'restaurer']);
Flight::route('GET|POST /suppressions/@type/@id/@action', [$suppressions, 'traiter']);

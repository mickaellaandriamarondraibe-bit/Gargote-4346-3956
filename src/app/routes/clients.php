<?php

// Gestion des clients.
// Garder /clients/nouveau avant /clients/@id : sinon « nouveau » serait lu comme un identifiant.
$clientController = new ClientController();

Flight::route('GET /clients', [$clientController, 'index']);
Flight::route('GET /clients/nouveau', [$clientController, 'nouveau']);
Flight::route('POST /clients/nouveau', [$clientController, 'creer']);
Flight::route('GET /clients/@id/modifier', [$clientController, 'modifierFormulaire']);
Flight::route('POST /clients/@id/modifier', [$clientController, 'modifier']);
Flight::route('GET /clients/@id/supprimer', [$clientController, 'confirmerSuppression']);
Flight::route('POST /clients/@id/supprimer', [$clientController, 'supprimer']);
Flight::route('GET /clients/@id', [$clientController, 'show']);

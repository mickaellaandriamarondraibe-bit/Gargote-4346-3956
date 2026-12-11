<?php

require_once __DIR__ . '/../repositories/Commande.php';
require_once __DIR__ . '/../controllers/CommandeController.php';

$commandeController = new CommandeController();

Flight::route('GET /commandes/nouvelle', [$commandeController, 'nouvelle']);
Flight::route('POST /commandes/nouvelle', [$commandeController, 'creer']);

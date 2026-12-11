<?php

require_once __DIR__ . '/../repositories/Commande.php';
require_once __DIR__ . '/../controllers/CommandeController.php';

$commandeController = new CommandeController();

Flight::route('GET /commandes', [$commandeController, 'index']);
Flight::route('GET /commandes/nouvelle', [$commandeController, 'nouvelle']);
Flight::route('POST /commandes/nouvelle', [$commandeController, 'creer']);
Flight::route('GET /commandes/@id/modifier', [$commandeController, 'modifier']);
Flight::route('POST /commandes/@id/modifier', [$commandeController, 'enregistrer']);
Flight::route('POST /commandes/@id/statut', [$commandeController, 'changerStatut']);
Flight::route('GET /commandes/@id', [$commandeController, 'show']);

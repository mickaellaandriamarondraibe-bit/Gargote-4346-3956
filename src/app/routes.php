<?php

$homeController = new HomeController();
$clientController = new ClientController();

Flight::route('GET /', [$homeController, 'index']);
Flight::route('GET /clients', [$clientController, 'index']);
Flight::route('GET /clients/@id', [$clientController, 'show']);

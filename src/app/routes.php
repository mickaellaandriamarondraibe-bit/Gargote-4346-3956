<?php

$homeController = new HomeController();
$clientController = new ClientController();

Flight::route('GET /', [$homeController, 'index']);

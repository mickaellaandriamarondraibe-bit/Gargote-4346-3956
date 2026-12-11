<?php

// Page d'accueil publique.
$homeController = new HomeController();

Flight::route('GET /', [$homeController, 'index']);

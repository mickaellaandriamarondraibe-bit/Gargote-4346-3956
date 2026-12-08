<?php

$homeController = new HomeController();

Flight::route('GET /', [$homeController, 'index']);

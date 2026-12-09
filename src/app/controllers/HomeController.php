<?php

class HomeController
{
    public function index(): void
    {
        Flight::render('home', [
            'message' => 'Hello FlightPHP !',
            'utilisateur' => $_SESSION['utilisateur'] ?? null
        ]);
    }
}

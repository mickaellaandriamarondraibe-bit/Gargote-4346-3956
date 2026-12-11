<?php

class HomeController
{
    public function index(): void
    {
        Flight::render('home', [
            'message' => 'Bienvenue chez Gargote Snack',
            'utilisateur' => $_SESSION['utilisateur'] ?? null
        ]);
    }
}

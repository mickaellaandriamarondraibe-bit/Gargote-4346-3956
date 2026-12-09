<?php

class Autorisation
{
    public static function roles(array $roles): bool
    {
        $utilisateur = $_SESSION['utilisateur'] ?? null;

        if (!$utilisateur) {
            Flight::redirect('/connexion');
            return false;
        }

        if (!in_array($utilisateur['role'], $roles, true)) {
            Flight::response()->status(403);
            Flight::render('erreurs/403');
            return false;
        }

        return true;
    }
}

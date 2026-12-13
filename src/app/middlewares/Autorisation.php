<?php

class Autorisation
{
    // Relit le rôle dans la base à chaque page : un changement de rôle
    // fait par l'administrateur s'applique tout de suite, sans reconnexion.
    // Un compte supprimé ou désactivé est déconnecté.
    public static function rafraichirRole(): void
    {
        if (!isset($_SESSION['utilisateur'])) {
            return;
        }
        $requete = Flight::db()->prepare(
            'SELECT r.nom FROM "User" u JOIN "Role" r ON r.id_role = u.id_role
             WHERE u.id_utilisateur = ? AND u.actif = 1'
        );
        $requete->execute([$_SESSION['utilisateur']['id']]);
        $role = $requete->fetchColumn();

        if ($role === false) {
            unset($_SESSION['utilisateur']);
        } else {
            $_SESSION['utilisateur']['role'] = $role;
        }
    }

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

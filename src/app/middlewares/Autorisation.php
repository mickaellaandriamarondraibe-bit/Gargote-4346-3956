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
            'SELECT r.nom, u.email_verifie_le
         FROM "User" u
         JOIN "Role" r ON r.id_role = u.id_role
         WHERE u.id_utilisateur = ? AND u.actif = 1'
        );

        $requete->execute([$_SESSION['utilisateur']['id']]);

        $utilisateur = $requete->fetch();

        if (!$utilisateur) {
            unset($_SESSION['utilisateur']);
            return;
        }

        $_SESSION['utilisateur']['role'] = $utilisateur['nom'];
        $_SESSION['utilisateur']['email_verifie'] =
            $utilisateur['email_verifie_le'] !== null;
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

        if (
            empty($utilisateur['email_verifie']) &&
            !in_array(Flight::request()->url, [
                '/verification',
                '/verification/renvoyer',
                '/deconnexion',
            ], true)
        ) {
            Flight::redirect('/verification');
            return false;
        }

        return true;
    }
}

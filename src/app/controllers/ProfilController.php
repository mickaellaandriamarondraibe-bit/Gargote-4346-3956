<?php

class ProfilController
{
    public function afficher(): void
    {
        if (!Autorisation::roles(['utilisateur', 'gestionnaire', 'administrateur'])) {
            return;
        }

        $infos = (new Profil(Flight::db()))->trouver((int) $_SESSION['utilisateur']['id']);
        $message = $_SESSION['flash_profil'] ?? null;
        unset($_SESSION['flash_profil']);

        $this->afficherFormulaire($infos['nom_complet'], $infos['email'], $infos['role'], [], $message);
    }

    public function enregistrer(): void
    {
        if (!$this->autorise()) {
            return;
        }

        $id = (int) $_SESSION['utilisateur']['id'];
        $profil = new Profil(Flight::db());

        // On ne lit QUE le nom et l'e-mail : un champ « rôle » envoyé est ignoré.
        $nom = trim((string) ($_POST['nom_complet'] ?? ''));
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $erreurs = [];

        if (mb_strlen($nom) < 2) {
            $erreurs['nom'] = 'Le nom doit contenir au moins 2 caractères.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs['email'] = 'L’adresse e-mail est invalide.';
        } elseif ($profil->emailPris($email, $id)) {
            $erreurs['email'] = 'Cette adresse e-mail est déjà utilisée.';
        }

        if ($erreurs !== []) {
            Flight::response()->status(422);
            $this->afficherFormulaire($nom, $email, $profil->trouver($id)['role'], $erreurs);
            return;
        }

        $profil->modifier($id, $nom, $email);
        $_SESSION['utilisateur']['nom'] = $nom; // nom à jour dans le menu
        $_SESSION['flash_profil'] = 'Votre profil a été modifié.';
        Flight::redirect('/profil');
    }

    public function changerMotDePasse(): void
    {
        if (!$this->autorise()) {
            return;
        }

        $id = (int) $_SESSION['utilisateur']['id'];
        $profil = new Profil(Flight::db());
        $ancien = (string) ($_POST['ancien_mot_de_passe'] ?? '');
        $nouveau = (string) ($_POST['nouveau_mot_de_passe'] ?? '');
        $erreurs = [];

        if (!password_verify($ancien, $profil->motDePasseHache($id))) {
            $erreurs['ancien'] = 'L’ancien mot de passe est incorrect.';
        }
        if (strlen($nouveau) < 8) {
            $erreurs['nouveau'] = 'Le nouveau mot de passe doit contenir au moins 8 caractères.';
        } elseif ($nouveau !== ($_POST['confirmation'] ?? '')) {
            $erreurs['confirmation'] = 'Les deux mots de passe ne correspondent pas.';
        }

        if ($erreurs !== []) {
            Flight::response()->status(422);
            $infos = $profil->trouver($id);
            $this->afficherFormulaire($infos['nom_complet'], $infos['email'], $infos['role'], $erreurs);
            return;
        }

        $profil->changerMotDePasse($id, $nouveau);
        $_SESSION['flash_profil'] = 'Votre mot de passe a été changé.';
        Flight::redirect('/profil');
    }

    // Connecté (n'importe quel rôle) et jeton CSRF valide.
    private function autorise(): bool
    {
        if (!Autorisation::roles(['utilisateur', 'gestionnaire', 'administrateur'])) {
            return false;
        }
        if (!Csrf::verifier($_POST['_csrf'] ?? null)) {
            Flight::response()->status(403);
            Flight::render('erreurs/403', ['message' => 'Le formulaire a expiré. Rechargez la page.']);
            return false;
        }

        return true;
    }

    private function afficherFormulaire(string $nom, string $email, string $role, array $erreurs = [], ?string $message = null): void
    {
        Flight::render('profil/index', [
            'nom' => $nom,
            'email' => $email,
            'role' => $role,
            'erreurs' => $erreurs,
            'message' => $message,
            'jetonCsrf' => Csrf::token(),
        ]);
    }
}

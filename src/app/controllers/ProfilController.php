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
            $erreurs['nom'] = Langue::texte('profil.erreur_nom');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs['email'] = Langue::texte('profil.erreur_email');
        } elseif ($profil->emailPris($email, $id)) {
            $erreurs['email'] = Langue::texte('profil.erreur_email_pris');
        }

        if ($erreurs !== []) {
            Flight::response()->status(422);
            $this->afficherFormulaire($nom, $email, $profil->trouver($id)['role'], $erreurs);
            return;
        }

        // L'adresse n'est jamais remplacée ici : la nouvelle doit d'abord être confirmée
        // par le lien envoyé (niveau 3, partie 1, étape 2). L'ancienne reste active jusque-là.
        $emailActuel = $profil->trouver($id)['email'];
        $profil->modifier($id, $nom, $emailActuel);
        $_SESSION['utilisateur']['nom'] = $nom; // nom à jour dans le menu
        $_SESSION['flash_profil'] = Langue::texte('profil.modifie');

        if ($email !== strtolower($emailActuel)) {
            $jetons = new EmailVerificationRepository(Flight::db());
            if ($jetons->demandesRecentes($id) >= 3) {
                $_SESSION['flash_profil'] .= ' ' . Langue::texte('profil.email_limite');
            } else {
                (new VerificationEmailController(new UserRepository(Flight::db()), $jetons))
                    ->envoyerJeton($id, $email, 'changement_email');
                $_SESSION['flash_profil'] .= ' ' . Langue::texte('profil.email_a_confirmer', ['email' => $email]);
            }
        }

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
            $erreurs['ancien'] = Langue::texte('mdp.erreur_ancien');
        }
        if (strlen($nouveau) < 8) {
            $erreurs['nouveau'] = Langue::texte('mdp.erreur_longueur');
        } elseif ($nouveau !== ($_POST['confirmation'] ?? '')) {
            $erreurs['confirmation'] = Langue::texte('mdp.erreur_confirmation');
        }

        if ($erreurs !== []) {
            Flight::response()->status(422);
            $infos = $profil->trouver($id);
            $this->afficherFormulaire($infos['nom_complet'], $infos['email'], $infos['role'], $erreurs);
            return;
        }

        $profil->changerMotDePasse($id, $nouveau);
        $_SESSION['flash_profil'] = Langue::texte('mdp.change');
        Flight::redirect('/profil');
    }

    // Préférences (niveau 3, partie 2, étape 3) : langue et notifications, enregistrées dans UserPreference.
    public function enregistrerPreferences(): void
    {
        if (!$this->autorise()) {
            return;
        }

        $id = (int) $_SESSION['utilisateur']['id'];
        $langue = (string) ($_POST['langue'] ?? '');
        // Case décochée : le navigateur n'envoie rien, donc notifications désactivées.
        $notifications = ($_POST['notifications'] ?? '') === '1';

        if (!isset(Langue::LANGUES[$langue])) {
            Flight::response()->status(422);
            $infos = (new Profil(Flight::db()))->trouver($id);
            $this->afficherFormulaire($infos['nom_complet'], $infos['email'], $infos['role'], ['langue' => Langue::texte('prefs.erreur_langue')]);
            return;
        }

        (new Preference(Flight::db()))->enregistrer($id, $langue, $notifications);
        Langue::oublier(); // le message ci-dessous est écrit dans la nouvelle langue
        $_SESSION['flash_profil'] = Langue::texte('prefs.enregistrees');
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
            'preferences' => Langue::preferences(),
            'langues' => Langue::LANGUES,
        ]);
    }
}

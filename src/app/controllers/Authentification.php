<?php

class Authentification
{
    public function __construct(private UserRepository $utilisateurs) {}

    public function afficherInscription(): void
    {
        if ($this->redirigerSiConnecte()) {
            return;
        }

        Flight::render('auth/inscription', [
            'nom' => '',
            'email' => '',
            'erreurs' => [],
            'succes' => Flight::request()->query->succes === '1',
            'jetonCsrf' => Csrf::token(),
        ]);
    }

    public function inscrire(): void
    {
        if ($this->redirigerSiConnecte() || !$this->verifierJetonCsrf()) {
            return;
        }

        $donnees = Flight::request()->data;

        $nom = trim((string) $donnees->nom_complet);
        $email = strtolower(trim((string) $donnees->email));
        $motDePasse = (string) $donnees->mot_de_passe;
        $confirmation = (string) $donnees->confirmation_mot_de_passe;
        $erreurs = [];

        if (strlen($nom) < 2) {
            $erreurs[] = 'Le nom doit contenir au moins 2 caractères.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = 'L’adresse e-mail est invalide.';
        } elseif ($this->utilisateurs->emailExiste($email)) {
            $erreurs[] = 'Cette adresse e-mail est déjà utilisée.';
        }

        if (strlen($motDePasse) < 8) {
            $erreurs[] = 'Le mot de passe doit contenir au moins 8 caractères.';
        }

        if ($confirmation !== $motDePasse) {
            $erreurs[] = 'Les mots de passe ne correspondent pas.';
        }

        if ($erreurs !== []) {
            Flight::render('auth/inscription', compact(
                'nom',
                'email',
                'erreurs'
            ) + [
                'succes' => false,
                'jetonCsrf' => Csrf::token(),
            ]);
            return;
        }

        $this->utilisateurs->creer(
            $nom,
            $email,
            password_hash($motDePasse, PASSWORD_DEFAULT)
        );

        Flight::redirect('/inscription?succes=1');
    }

    public function afficherConnexion(): void
    {
        if ($this->redirigerSiConnecte()) {
            return;
        }

        Flight::render('auth/connexion', [
            'email' => '',
            'erreur' => '',
            'jetonCsrf' => Csrf::token(),
        ]);
    }

    public function connecter(): void
    {
        if ($this->redirigerSiConnecte() || !$this->verifierJetonCsrf()) {
            return;
        }

        $email = strtolower(trim((string) Flight::request()->data->email));
        $motDePasse = (string) Flight::request()->data->mot_de_passe;
        $utilisateur = $this->utilisateurs->trouverParEmail($email);

        if (!$utilisateur || !$utilisateur['actif'] ||
            !password_verify($motDePasse, $utilisateur['mot_de_passe_hache'])) {
            Journal::noter('connexion_echouee', 'User', $utilisateur['id_utilisateur'] ?? null, 'E-mail saisi : ' . $email);
            Flight::render('auth/connexion', [
                'email' => $email,
                'erreur' => 'E-mail ou mot de passe incorrect.',
                'jetonCsrf' => Csrf::token(),
            ]);
            return;
        }

        session_regenerate_id(true);
        $_SESSION['utilisateur'] = [
            'id' => $utilisateur['id_utilisateur'],
            'nom' => $utilisateur['nom_complet'],
            'role' => $utilisateur['role']
        ];

        Flight::redirect('/');
    }

    public function deconnecter(): void
    {
        $_SESSION = [];
        session_destroy();
        Flight::redirect('/connexion');
    }

    private function redirigerSiConnecte(): bool
    {
        if (isset($_SESSION['utilisateur'])) {
            Flight::redirect('/');
            return true;
        }

        return false;
    }

    private function verifierJetonCsrf(): bool
    {
        if (Csrf::verifier($_POST['_csrf'] ?? null)) {
            return true;
        }

        Flight::response()->status(403);
        Flight::render('erreurs/403', [
            'message' => 'Le formulaire a expiré ou n’est plus valide.'
        ]);
        return false;
    }
}

<?php
require_once __DIR__ . '/../services/EmailSimulator.php';
require_once __DIR__ . '/../repositories/PasswordResetRepository.php';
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

        $idUtilisateur = $this->utilisateurs->creer(
            $nom,
            $email,
            password_hash($motDePasse, PASSWORD_DEFAULT)
        );

        $token = bin2hex(random_bytes(32));

        $repository = new EmailVerificationRepository(Flight::db());

        $repository->creer(
            $idUtilisateur,
            'inscription',
            $email,
            hash('sha256', $token)
        );

        $lien = $this->urlApplication() . '/verification/confirmer/' . $token;

        EmailSimulator::envoyer(
            $email,
            'Vérification de votre adresse e-mail',
            $lien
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

        if (
            !$utilisateur || !$utilisateur['actif'] ||
            !password_verify($motDePasse, $utilisateur['mot_de_passe_hache'])
        ) {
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
            'role' => $utilisateur['role'],
            'email_verifie' => $utilisateur['email_verifie_le'] !== null,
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

    public function afficherReset(): void
    {
        if ($this->redirigerSiConnecte()) {
            return;
        }

        Flight::render('auth/reset', [
            'mode' => 'demande',
            'email' => '',
            'erreurs' => [],
            'succes' => false,
            'jetonCsrf' => Csrf::token(),
        ]);
    }

    public function resetMotDePasse(): void
    {
        if ($this->redirigerSiConnecte() || !$this->verifierJetonCsrf()) {
            return;
        }

        $email = strtolower(trim((string) Flight::request()->data->email));

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Flight::render('auth/reset', [
                'mode' => 'demande',
                'email' => $email,
                'erreurs' => ['Veuillez saisir une adresse e-mail valide.'],
                'succes' => false,
                'jetonCsrf' => Csrf::token(),
            ]);
            return;
        }

        $resetRepository = new PasswordResetRepository(Flight::db());

        if ($resetRepository->enregistrerDemande($email)) {
            $utilisateur = $this->utilisateurs->trouverParEmail($email);

            if ($utilisateur && $utilisateur['actif']) {
                $token = bin2hex(random_bytes(32));
                $tokenHache = hash('sha256', $token);

                $resetRepository->creer(
                    (int) $utilisateur['id_utilisateur'],
                    $tokenHache
                );

                $lien = $this->urlApplication() . '/reset/' . $token;

                EmailSimulator::envoyer(
                    $email,
                    'Réinitialisation du mot de passe',
                    $lien
                );
            }
        }

        Flight::render('auth/reset', [
            'mode' => 'demande',
            'email' => '',
            'erreurs' => [],
            'succes' => true,
            'jetonCsrf' => Csrf::token(),
        ]);
    }

    public function afficherNouveauMotDePasse(string $token): void
    {
        if ($this->redirigerSiConnecte()) {
            return;
        }

        $repository = new PasswordResetRepository(Flight::db());
        $jeton = $repository->trouverValide(hash('sha256', $token));

        if (!$jeton) {
            Flight::response()->status(400);

            Flight::render('auth/reset', [
                'mode' => 'demande',
                'email' => '',
                'erreurs' => ['Ce lien est invalide ou a expiré.'],
                'succes' => false,
                'jetonCsrf' => Csrf::token(),
            ]);
            return;
        }

        Flight::render('auth/reset', [
            'mode' => 'nouveau',
            'token' => $token,
            'erreurs' => [],
            'succes' => false,
            'jetonCsrf' => Csrf::token(),
        ]);
    }

    public function enregistrerNouveauMotDePasse(string $token): void
    {
        if ($this->redirigerSiConnecte() || !$this->verifierJetonCsrf()) {
            return;
        }

        $motDePasse = (string) Flight::request()->data->mot_de_passe;
        $confirmation = (string) Flight::request()->data->confirmation_mot_de_passe;

        $erreurs = [];

        if (strlen($motDePasse) < 8) {
            $erreurs[] = 'Le mot de passe doit contenir au moins 8 caractères.';
        }

        if ($confirmation !== $motDePasse) {
            $erreurs[] = 'Les mots de passe ne correspondent pas.';
        }

        $repository = new PasswordResetRepository(Flight::db());
        $jeton = $repository->trouverValide(hash('sha256', $token));

        if (!$jeton) {
            $erreurs[] = 'Ce lien est invalide ou a expiré.';
        }

        if ($erreurs !== []) {
            Flight::response()->status(400);

            Flight::render('auth/reset', [
                'mode' => 'nouveau',
                'token' => $token,
                'erreurs' => $erreurs,
                'succes' => false,
                'jetonCsrf' => Csrf::token(),
            ]);
            return;
        }

        $db = Flight::db();

        try {
            $db->beginTransaction();

            if (!$repository->consommer((int) $jeton['id_token'])) {
                throw new RuntimeException('Jeton déjà utilisé ou expiré.');
            }

            $modificationReussie = $this->utilisateurs->modifierMotDePasse(
                (int) $jeton['id_utilisateur'],
                password_hash($motDePasse, PASSWORD_DEFAULT)
            );

            if (!$modificationReussie) {
                throw new RuntimeException(
                    'La modification du mot de passe a échoué.'
                );
            }

            $db->commit();

            Flight::redirect('/connexion?reset=1');
        } catch (Throwable $erreur) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            Flight::response()->status(400);

            Flight::render('auth/reset', [
                'mode' => 'nouveau',
                'token' => $token,
                'erreurs' => ['Impossible de réinitialiser le mot de passe. Réessayez.'],
                'succes' => false,
                'jetonCsrf' => Csrf::token(),
            ]);
        }
    }

    private function urlApplication(): string
    {
        $schema = (
            !empty($_SERVER['HTTPS']) &&
            $_SERVER['HTTPS'] !== 'off'
        ) ? 'https' : 'http';

        return $schema . '://' . $_SERVER['HTTP_HOST'];
    }
}

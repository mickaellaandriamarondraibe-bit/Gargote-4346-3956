<?php
declare(strict_types=1);

final class VerificationEmailController
{
    public function __construct(
        private UserRepository $utilisateurs,
        private EmailVerificationRepository $jetons
    ) {
    }

    public function afficher(): void
    {
        if (!isset($_SESSION['utilisateur'])) {
            Flight::redirect('/connexion');
            return;
        }

        Flight::render('auth/verification', [
            'succes' => false,
            'erreur' => '',
            'jetonCsrf' => Csrf::token(),
        ]);
    }

    public function renvoyer(): void
    {
        if (!isset($_SESSION['utilisateur'])) {
            Flight::redirect('/connexion');
            return;
        }

        if (!Csrf::verifier($_POST['_csrf'] ?? null)) {
            Flight::response()->status(403);
            Flight::render('erreurs/403');
            return;
        }

        $id = (int) $_SESSION['utilisateur']['id'];
        $utilisateur = $this->utilisateurs->trouverParId($id);

        if (!$utilisateur) {
            Flight::redirect('/connexion');
            return;
        }

        if ($utilisateur['email_verifie_le'] !== null) {
            Flight::redirect('/');
            return;
        }

        if ($this->jetons->demandesRecentes($id) >= 3) {
            Flight::render('auth/verification', [
                'succes' => false,
                'erreur' => 'Vous avez atteint la limite de demandes. Réessayez plus tard.',
                'jetonCsrf' => Csrf::token(),
            ]);
            return;
        }

        $this->envoyerJeton($id, $utilisateur['email'], 'inscription');

        Flight::render('auth/verification', [
            'succes' => true,
            'erreur' => '',
            'jetonCsrf' => Csrf::token(),
        ]);
    }

    public function confirmer(string $token): void
    {
        $jeton = $this->jetons->trouverValide(hash('sha256', $token));

        if (!$jeton) {
            Flight::response()->status(400);
            Flight::render('auth/verification', [
                'succes' => false,
                'erreur' => 'Ce lien est invalide ou a expiré.',
                'jetonCsrf' => Csrf::token(),
            ]);
            return;
        }

        $db = Flight::db();

        try {
            $db->beginTransaction();

            if (!$this->jetons->consommer((int) $jeton['id_token'])) {
                throw new RuntimeException('Jeton déjà utilisé ou expiré.');
            }

            $id = (int) $jeton['id_utilisateur'];

            if ($jeton['type'] === 'inscription') {
                $this->utilisateurs->marquerEmailVerifie($id);
            } elseif ($jeton['type'] === 'changement_email') {
                $this->utilisateurs->modifierEmail($id, $jeton['email_cible']);
            }

            $db->commit();

            if (
                isset($_SESSION['utilisateur']) &&
                (int) $_SESSION['utilisateur']['id'] === $id
            ) {
                $_SESSION['utilisateur']['email_verifie'] = true;
            }

            Flight::render('auth/verification', [
                'succes' => true,
                'erreur' => '',
                'jetonCsrf' => Csrf::token(),
            ]);
        } catch (Throwable $erreur) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            error_log($erreur->getMessage());

            Flight::response()->status(400);
            Flight::render('auth/verification', [
                'succes' => false,
                'erreur' => 'Impossible de confirmer cette adresse.',
                'jetonCsrf' => Csrf::token(),
            ]);
        }
    }

    public function demanderChangementEmail(): void
    {
        if (!isset($_SESSION['utilisateur'])) {
            Flight::redirect('/connexion');
            return;
        }

        if (!Csrf::verifier($_POST['_csrf'] ?? null)) {
            Flight::response()->status(403);
            Flight::render('erreurs/403');
            return;
        }

        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $id = (int) $_SESSION['utilisateur']['id'];

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Flight::response()->status(400);
            Flight::render('auth/verification', [
                'succes' => false,
                'erreur' => 'Adresse e-mail invalide.',
                'jetonCsrf' => Csrf::token(),
            ]);
            return;
        }

        if ($this->utilisateurs->emailExiste($email)) {
            Flight::response()->status(400);
            Flight::render('auth/verification', [
                'succes' => false,
                'erreur' => 'Cette adresse e-mail est déjà utilisée.',
                'jetonCsrf' => Csrf::token(),
            ]);
            return;
        }

        if ($this->jetons->demandesRecentes($id) >= 3) {
            Flight::response()->status(429);
            Flight::render('auth/verification', [
                'succes' => false,
                'erreur' => 'Limite de demandes atteinte. Réessayez plus tard.',
                'jetonCsrf' => Csrf::token(),
            ]);
            return;
        }

        $this->envoyerJeton($id, $email, 'changement_email');

        Flight::render('auth/verification', [
            'succes' => true,
            'erreur' => '',
            'jetonCsrf' => Csrf::token(),
        ]);
    }

    // Aussi utilisé par le formulaire « Mon profil » quand l'adresse saisie change.
    public function envoyerJeton(
        int $id,
        string $email,
        string $type
    ): void {
        $token = bin2hex(random_bytes(32));

        $this->jetons->creer(
            $id,
            $type,
            $email,
            hash('sha256', $token)
        );

        $lien = $this->urlApplication() . '/verification/confirmer/' . $token;

        EmailSimulator::envoyer(
            $email,
            $type === 'inscription'
                ? 'Vérification de votre adresse e-mail'
                : 'Confirmation de votre nouvelle adresse e-mail',
            $lien
        );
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
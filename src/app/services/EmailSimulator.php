<?php

declare(strict_types=1);

final class EmailSimulator
{
    public static function envoyer(
        string $destinataire,
        string $sujet,
        string $lien
    ): void {
        // Racine du projet Gargote
        $repertoire = dirname(__DIR__, 2) . '/storage/logs';

        // Création automatique du dossier
        if (
            !is_dir($repertoire) &&
            !mkdir($repertoire, 0700, true) &&
            !is_dir($repertoire)
        ) {
            throw new RuntimeException(
                'Impossible de créer le dossier des journaux.'
            );
        }

        $fichier = $repertoire . '/emails.log';

        $contenu = sprintf(
            "[%s]\nDestinataire : %s\nSujet : %s\nLien : %s\n\n",
            date('Y-m-d H:i:s'),
            $destinataire,
            $sujet,
            $lien
        );

        if (
            file_put_contents(
                $fichier,
                $contenu,
                FILE_APPEND | LOCK_EX
            ) === false
        ) {
            throw new RuntimeException(
                'Impossible d’écrire le journal des e-mails.'
            );
        }

        chmod($fichier, 0600);

        // Mode démonstration : le message est aussi gardé dans la session de ce navigateur,
        // pour être affiché une fois sur la page suivante (voir partials/header.php).
        if (self::boiteDemoActive()) {
            $_SESSION['email_simule'] = [
                'destinataire' => $destinataire,
                'sujet' => $sujet,
                'lien' => $lien,
            ];
        }
    }

    // Vrai seulement en démonstration locale : jamais pour un visiteur venant d'une autre machine,
    // car le lien affiché permet de changer le mot de passe du compte.
    public static function boiteDemoActive(): bool
    {
        return defined('BOITE_EMAIL_DEMO') && BOITE_EMAIL_DEMO
            && in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);
    }

    // Dernier e-mail simulé de ce navigateur, retiré de la session une fois lu.
    public static function prendreDernier(): ?array
    {
        if (!self::boiteDemoActive() || !isset($_SESSION['email_simule'])) {
            return null;
        }
        $email = $_SESSION['email_simule'];
        unset($_SESSION['email_simule']);

        return $email;
    }
}
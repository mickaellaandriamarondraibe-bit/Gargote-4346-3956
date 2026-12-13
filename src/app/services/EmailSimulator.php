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
    }
}
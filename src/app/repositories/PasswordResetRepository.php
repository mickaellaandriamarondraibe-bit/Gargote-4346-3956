<?php

declare(strict_types=1);

final class PasswordResetRepository
{
    public function __construct(private PDO $db)
    {
    }

    public function enregistrerDemande(string $email): bool
    {
        $requete = $this->db->prepare(
            'SELECT COUNT(*)
             FROM "PasswordResetRequest"
             WHERE email = :email
               AND demande_le >= datetime(\'now\', \'-1 hour\')'
        );

        $requete->execute(['email' => $email]);

        if ((int) $requete->fetchColumn() >= 3) {
            return false;
        }

        $requete = $this->db->prepare(
            'INSERT INTO "PasswordResetRequest" (email)
             VALUES (:email)'
        );

        $requete->execute(['email' => $email]);

        return true;
    }

    public function creer(int $idUtilisateur, string $tokenHache): void
    {
        $requete = $this->db->prepare(
            'DELETE FROM "PasswordResetToken"
             WHERE id_utilisateur = :id_utilisateur'
        );
        $requete->execute(['id_utilisateur' => $idUtilisateur]);

        $requete = $this->db->prepare(
            'INSERT INTO "PasswordResetToken"
                (id_utilisateur, token_hache, expire_le)
             VALUES (
                :id_utilisateur,
                :token_hache,
                datetime(\'now\', \'+5 minutes\')
             )'
        );

        $requete->execute([
            'id_utilisateur' => $idUtilisateur,
            'token_hache' => $tokenHache,
        ]);
    }

    public function trouverValide(string $tokenHache): array|false
    {
        $requete = $this->db->prepare(
            'SELECT id_token, id_utilisateur
             FROM "PasswordResetToken"
             WHERE token_hache = :token_hache
               AND utilise_le IS NULL
               AND expire_le > datetime(\'now\')
             LIMIT 1'
        );

        $requete->execute(['token_hache' => $tokenHache]);

        return $requete->fetch();
    }

    public function consommer(int $idToken): bool
    {
        $requete = $this->db->prepare(
            'UPDATE "PasswordResetToken"
             SET utilise_le = CURRENT_TIMESTAMP
             WHERE id_token = :id_token
               AND utilise_le IS NULL
               AND expire_le > CURRENT_TIMESTAMP'
        );

        $requete->execute(['id_token' => $idToken]);

        return $requete->rowCount() === 1;
    }
}
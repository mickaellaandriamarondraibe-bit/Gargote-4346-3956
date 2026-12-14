<?php
declare(strict_types=1);

final class EmailVerificationRepository
{
    public function __construct(private PDO $db)
    {
    }

    public function creer(
        int $idUtilisateur,
        string $type,
        string $emailCible,
        string $tokenHache
    ): void {
        $this->db->prepare(
            'UPDATE "EmailVerificationToken"
             SET utilise_le = CURRENT_TIMESTAMP
             WHERE id_utilisateur = :id
               AND type = :type
               AND utilise_le IS NULL'
        )->execute([
            'id' => $idUtilisateur,
            'type' => $type,
        ]);

        $requete = $this->db->prepare(
            'INSERT INTO "EmailVerificationToken"
                (id_utilisateur, type, email_cible, token_hache, expire_le)
             VALUES
                (:id, :type, :email, :token, datetime(\'now\', \'+30 minutes\'))'
        );

        $requete->execute([
            'id' => $idUtilisateur,
            'type' => $type,
            'email' => $emailCible,
            'token' => $tokenHache,
        ]);
    }

    public function trouverValide(string $tokenHache): array|false
    {
        $requete = $this->db->prepare(
            'SELECT *
             FROM "EmailVerificationToken"
             WHERE token_hache = :token
               AND utilise_le IS NULL
               AND expire_le > CURRENT_TIMESTAMP
             LIMIT 1'
        );

        $requete->execute(['token' => $tokenHache]);

        return $requete->fetch();
    }

    public function consommer(int $idToken): bool
    {
        $requete = $this->db->prepare(
            'UPDATE "EmailVerificationToken"
             SET utilise_le = CURRENT_TIMESTAMP
             WHERE id_token = :id
               AND utilise_le IS NULL
               AND expire_le > CURRENT_TIMESTAMP'
        );

        $requete->execute(['id' => $idToken]);

        return $requete->rowCount() === 1;
    }

    public function demandesRecentes(int $idUtilisateur): int
    {
        $requete = $this->db->prepare(
            'SELECT COUNT(*)
             FROM "EmailVerificationToken"
             WHERE id_utilisateur = :id
               AND cree_le >= datetime(\'now\', \'-1 hour\')'
        );

        $requete->execute(['id' => $idUtilisateur]);

        return (int) $requete->fetchColumn();
    }
}
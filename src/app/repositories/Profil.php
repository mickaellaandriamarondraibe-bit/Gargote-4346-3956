<?php

class Profil
{
    public function __construct(private PDO $db)
    {
    }

    public function trouver(int $idUtilisateur): ?array
    {
        $requete = $this->db->prepare(
            'SELECT u.nom_complet, u.email, r.nom AS role
             FROM "User" u
             JOIN "Role" r ON r.id_role = u.id_role
             WHERE u.id_utilisateur = ?'
        );
        $requete->execute([$idUtilisateur]);

        return $requete->fetch() ?: null;
    }

    // L'e-mail est-il déjà pris par un autre compte ?
    public function emailPris(string $email, int $idUtilisateur): bool
    {
        $requete = $this->db->prepare(
            'SELECT 1 FROM "User" WHERE email = ? AND id_utilisateur <> ?'
        );
        $requete->execute([$email, $idUtilisateur]);

        return $requete->fetchColumn() !== false;
    }

    // Seuls le nom et l'e-mail sont modifiés : jamais le rôle.
    public function modifier(int $idUtilisateur, string $nom, string $email): void
    {
        $this->db->prepare(
            'UPDATE "User" SET nom_complet = ?, email = ? WHERE id_utilisateur = ?'
        )->execute([$nom, $email, $idUtilisateur]);
    }

    public function motDePasseHache(int $idUtilisateur): string
    {
        $requete = $this->db->prepare('SELECT mot_de_passe_hache FROM "User" WHERE id_utilisateur = ?');
        $requete->execute([$idUtilisateur]);

        return (string) $requete->fetchColumn();
    }

    public function changerMotDePasse(int $idUtilisateur, string $nouveau): void
    {
        $this->db->prepare('UPDATE "User" SET mot_de_passe_hache = ? WHERE id_utilisateur = ?')
            ->execute([password_hash($nouveau, PASSWORD_DEFAULT), $idUtilisateur]);
    }
}

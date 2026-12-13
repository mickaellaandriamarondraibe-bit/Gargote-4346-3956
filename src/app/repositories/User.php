<?php

class UserRepository
{
    public function __construct(private PDO $db) {}

    public function emailExiste(string $email): bool
    {
        $requete = $this->db->prepare(
            'SELECT 1 FROM "User" WHERE email = :email LIMIT 1'
        );
        $requete->execute(['email' => $email]);

        return $requete->fetchColumn() !== false;
    }

    public function trouverParEmail(string $email): array|false
    {
        $requete = $this->db->prepare(
            'SELECT u.*, r.nom AS role
             FROM "User" u
             JOIN "Role" r ON r.id_role = u.id_role
             WHERE u.email = :email'
        );
        $requete->execute(['email' => $email]);

        return $requete->fetch();
    }


    public function creer(
        string $nom,
        string $email,
        string $motDePasseHache
    ): int {
        $requete = $this->db->prepare(
            'INSERT INTO "User"
            (id_role, nom_complet, email, mot_de_passe_hache)
         VALUES (
            (SELECT id_role FROM "Role" WHERE nom = :role),
            :nom,
            :email,
            :mot_de_passe_hache
         )'
        );

        $requete->execute([
            'role' => 'utilisateur',
            'nom' => $nom,
            'email' => $email,
            'mot_de_passe_hache' => $motDePasseHache,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function modifierMotDePasse(int $idUtilisateur, string $motDePasseHache): bool
    {
        $requete = $this->db->prepare(
            'UPDATE "User"
         SET mot_de_passe_hache = :mot_de_passe_hache
         WHERE id_utilisateur = :id_utilisateur'
        );

        $requete->execute([
            'mot_de_passe_hache' => $motDePasseHache,
            'id_utilisateur' => $idUtilisateur,
        ]);

        return $requete->rowCount() > 0;
    }

    public function marquerEmailVerifie(int $idUtilisateur): bool
    {
        $requete = $this->db->prepare(
            'UPDATE "User"
         SET email_verifie_le = CURRENT_TIMESTAMP
         WHERE id_utilisateur = :id'
        );

        $requete->execute(['id' => $idUtilisateur]);

        return $requete->rowCount() === 1;
    }

    public function modifierEmail(int $idUtilisateur, string $email): bool
    {
        $requete = $this->db->prepare(
            'UPDATE "User"
         SET email = :email
         WHERE id_utilisateur = :id'
        );

        $requete->execute([
            'email' => $email,
            'id' => $idUtilisateur,
        ]);

        return $requete->rowCount() === 1;
    }

    public function trouverParId(int $id): array|false
    {
        $requete = $this->db->prepare(
            'SELECT u.*, r.nom AS role
         FROM "User" u
         JOIN "Role" r ON r.id_role = u.id_role
         WHERE u.id_utilisateur = :id'
        );

        $requete->execute(['id' => $id]);

        return $requete->fetch();
    }
}

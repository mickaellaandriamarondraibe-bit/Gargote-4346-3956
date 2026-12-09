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

    public function creer(string $nom,string $email,string $motDePasseHache
    ): void {
        $requete = $this->db->prepare(
            'INSERT INTO "User" (id_role, nom_complet, email, mot_de_passe_hache
            ) VALUES ((SELECT id_role FROM "Role" WHERE nom = :role),:nom, :email, :mot_de_passe_hache
            )'
        );
        $requete->execute([
            'role' => 'utilisateur',
            'nom' => $nom,
            'email' => $email,
            'mot_de_passe_hache' => $motDePasseHache
        ]);
    }
}

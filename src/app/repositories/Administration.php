<?php

// Comptes utilisateurs et rôles, pour l'administrateur.
class Administration
{
    public function __construct(private PDO $db) {}

    public function utilisateurs(): array
    {
        return $this->db->query(
            'SELECT u.id_utilisateur, u.nom_complet, u.email, u.id_role, r.nom AS role
             FROM "User" u JOIN "Role" r ON r.id_role = u.id_role ORDER BY u.nom_complet'
        )->fetchAll();
    }

    public function utilisateur(int $id): ?array
    {
        $requete = $this->db->prepare(
            'SELECT u.id_utilisateur, u.nom_complet, u.id_role, r.nom AS role
             FROM "User" u JOIN "Role" r ON r.id_role = u.id_role WHERE u.id_utilisateur = ?'
        );
        $requete->execute([$id]);
        return $requete->fetch() ?: null;
    }

    public function roles(): array
    {
        return $this->db->query('SELECT id_role, nom FROM "Role" WHERE nom <> \'visiteur\' ORDER BY id_role')->fetchAll();
    }

    public function changerRole(int $idUtilisateur, int $idRole): void
    {
        $this->db->prepare('UPDATE "User" SET id_role = ? WHERE id_utilisateur = ?')->execute([$idRole, $idUtilisateur]);
    }
}

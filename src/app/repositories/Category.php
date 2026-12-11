<?php

final class Category
{
    public function __construct(private PDO $db)
    {
    }

    /**
     * Retourne toutes les catégories non supprimées.
     *
     * @return array<int, array{id_categorie: int, nom: string, description: string|null}>
     */
    public function lister(): array
    {
        $requete = $this->db->query(
            'SELECT id_categorie, nom, description
             FROM "Category"
             WHERE supprime_le IS NULL
             ORDER BY nom COLLATE NOCASE ASC, id_categorie ASC'
        );

        return $requete->fetchAll();
    }

    /**
     * Vérifie qu'une catégorie existe et n'est pas supprimée.
     */
    public function existe(int $id): bool
    {
        $requete = $this->db->prepare(
            'SELECT COUNT(*)
             FROM "Category"
             WHERE id_categorie = :id
               AND supprime_le IS NULL'
        );

        $requete->bindValue(':id', $id, PDO::PARAM_INT);
        $requete->execute();

        return (int) $requete->fetchColumn() > 0;
    }

    /**
     * Recherche une catégorie par son identifiant.
     */
    public function trouverParId(int $id): ?array
    {
        $requete = $this->db->prepare(
            'SELECT id_categorie, nom, description
             FROM "Category"
             WHERE id_categorie = :id
               AND supprime_le IS NULL'
        );

        $requete->bindValue(':id', $id, PDO::PARAM_INT);
        $requete->execute();

        $categorie = $requete->fetch();

        return $categorie === false ? null : $categorie;
    }
}
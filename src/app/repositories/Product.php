<?php

final class Product
{
    public function __construct(private PDO $db) {}

    /**
     * Liste les produits avec leur catégorie et un tri côté serveur.
     *
     * @return array<int, array>
     */
    public function lister(
        int $limite,
        int $decalage,
        string $tri = 'nom',
        string $ordre = 'asc',
        array $filtres = []
    ): array {
        // Liste blanche des colonnes autorisées pour le tri.
        $colonnesAutorisees = [
            'nom' => 'p.nom',
            'categorie' => 'c.nom',
            'prix' => 'p.prix',
            'stock' => 'p.stock',
            'disponibilite' => 'p.disponible',
        ];

        // Sécurisation du nom de colonne.
        $colonne = $colonnesAutorisees[$tri]
            ?? $colonnesAutorisees['nom'];

        // Seuls ASC et DESC sont autorisés.
        $sens = strtolower($ordre) === 'desc'
            ? 'DESC'
            : 'ASC';

        [$source, $params] = $this->source($filtres);
        $sql = '
        SELECT
            p.id_produit,
            p.nom,
            p.description,
            p.prix,
            p.stock,
            p.disponible,
            p.id_categorie,
            c.nom AS categorie
        ' . $source . ' ORDER BY ' . $colonne . '
            ' . ($colonne === 'p.nom' || $colonne === 'c.nom'
            ? 'COLLATE NOCASE'
            : '') . '
            ' . $sens . ',
            p.id_produit ASC
        LIMIT :limite OFFSET :decalage
    ';

        $requete = $this->db->prepare($sql);
        foreach ($params as $cle => $valeur) {
            $requete->bindValue($cle, $valeur);
        }

        $requete->bindValue(':limite', $limite, PDO::PARAM_INT);
        $requete->bindValue(':decalage', $decalage, PDO::PARAM_INT);

        $requete->execute();

        return $requete->fetchAll();
    }
    /**
     * Compte les produits actifs.
     */
    public function compter(array $filtres = []): int
    {
        [$source, $params] = $this->source($filtres);
        $requete = $this->db->prepare('SELECT COUNT(*) ' . $source);
        $requete->execute($params);

        return (int) $requete->fetchColumn();
    }

    // Les lignes et le compteur utilisent exactement les mêmes critères.
    private function source(array $filtres): array
    {
        $sql = 'FROM "Product" p
        INNER JOIN "Category" c
            ON c.id_categorie = p.id_categorie
        WHERE p.supprime_le IS NULL
          AND c.supprime_le IS NULL';
        $params = [];
        if (isset($filtres['stock_max'])) {
            $sql .= ' AND p.stock <= :stock_max';
            $params[':stock_max'] = $filtres['stock_max'];
        }
        if (isset($filtres['categorie'])) {
            $sql .= ' AND p.id_categorie = :categorie';
            $params[':categorie'] = $filtres['categorie'];
        }
        if (isset($filtres['q'])) {
            $sql .= ' AND (instr(lower(p.nom), lower(:q)) > 0 OR instr(lower(p.description), lower(:q)) > 0 OR instr(lower(c.nom), lower(:q)) > 0)';
            $params[':q'] = $filtres['q'];
        }

        return [$sql, $params];
    }

    /**
     * Recherche un produit par son identifiant.
     */
    public function trouverParId(int $id): ?array
    {
        $requete = $this->db->prepare(
            'SELECT
                p.id_produit,
                p.id_categorie,
                p.nom,
                p.description,
                p.prix,
                p.stock,
                p.disponible,
                c.nom AS categorie
             FROM "Product" p
             INNER JOIN "Category" c
                ON c.id_categorie = p.id_categorie
             WHERE p.id_produit = :id
               AND p.supprime_le IS NULL
               AND c.supprime_le IS NULL'
        );

        $requete->bindValue(':id', $id, PDO::PARAM_INT);
        $requete->execute();

        $produit = $requete->fetch();

        return $produit === false ? null : $produit;
    }

    /**
     * Crée un produit.
     *
     * @param array $donnees
     */
    public function creer(array $donnees): int
    {
        $requete = $this->db->prepare(
            'INSERT INTO "Product" (
                id_categorie,
                nom,
                description,
                prix,
                stock,
                disponible
             ) VALUES (
                :id_categorie,
                :nom,
                :description,
                :prix,
                :stock,
                :disponible
             )'
        );

        $requete->execute([
            'id_categorie' => $donnees['id_categorie'],
            'nom' => $donnees['nom'],
            'description' => $donnees['description'] === ''
                ? null
                : $donnees['description'],
            'prix' => $donnees['prix'],
            'stock' => $donnees['stock'],
            'disponible' => $donnees['disponible'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * Modifie un produit existant.
     */
    public function modifier(int $id, array $donnees): bool
    {
        $requete = $this->db->prepare(
            'UPDATE "Product"
             SET
                id_categorie = :id_categorie,
                nom = :nom,
                description = :description,
                prix = :prix,
                stock = :stock,
                disponible = :disponible
             WHERE id_produit = :id
               AND supprime_le IS NULL'
        );

        $requete->execute([
            'id_categorie' => $donnees['id_categorie'],
            'nom' => $donnees['nom'],
            'description' => $donnees['description'] === ''
                ? null
                : $donnees['description'],
            'prix' => $donnees['prix'],
            'stock' => $donnees['stock'],
            'disponible' => $donnees['disponible'],
            'id' => $id,
        ]);

        return $requete->rowCount() > 0
            || $this->trouverParId($id) !== null;
    }

    /**
     * La contrainte UNIQUE inclut aussi les fiches archivées.
     *
     * @return bool
     */
    public function existeDeja(
        int $idCategorie,
        string $nom,
        ?int $idIgnore = null
    ): bool {
        $sql = '
            SELECT COUNT(*)
            FROM "Product"
            WHERE id_categorie = :id_categorie
              AND nom = :nom
        ';

        $parametres = [
            'id_categorie' => $idCategorie,
            'nom' => $nom,
        ];

        if ($idIgnore !== null) {
            $sql .= ' AND id_produit != :id_ignore';
            $parametres['id_ignore'] = $idIgnore;
        }

        $requete = $this->db->prepare($sql);
        $requete->execute($parametres);

        return (int) $requete->fetchColumn() > 0;
    }
}

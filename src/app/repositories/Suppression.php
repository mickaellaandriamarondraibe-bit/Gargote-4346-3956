<?php

final class Suppression
{
    // Les identifiants SQL viennent uniquement de cette liste.
    private const TABLES = [
        'clients' => ['Customer', 'id_client', 'nom_complet'],
        'produits' => ['Product', 'id_produit', 'nom'],
        'categories' => ['Category', 'id_categorie', 'nom'],
        'ingredients' => ['Ingredient', 'id_ingredient', 'nom'],
    ];

    public function __construct(private PDO $db) {}

    public function lister(string $type, bool $archives): array
    {
        [$table, $cle, $nom] = self::TABLES[$type];
        $etat = $archives ? 'IS NOT NULL' : 'IS NULL';
        return $this->db->query(
            "SELECT $cle AS id, $nom AS nom, supprime_le FROM $table
             WHERE supprime_le $etat ORDER BY $nom COLLATE NOCASE, $cle"
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function trouver(string $type, int $id, bool $archive): ?array
    {
        [$table, $cle, $nom] = self::TABLES[$type];
        $etat = $archive ? 'IS NOT NULL' : 'IS NULL';
        $requete = $this->db->prepare("SELECT $nom AS nom FROM $table WHERE $cle = ? AND supprime_le $etat");
        $requete->execute([$id]);
        return $requete->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function supprimer(string $type, int $id, bool $definitif): void
    {
        [$table, $cle] = self::TABLES[$type];
        // Vérifier les liens et effectuer la suppression dans la même transaction.
        $this->db->beginTransaction();
        try {
            $this->verifierLiens($type, $id, $definitif);
            $sql = $definitif
                ? "DELETE FROM $table WHERE $cle = ? AND supprime_le IS NOT NULL"
                : "UPDATE $table SET supprime_le = CURRENT_TIMESTAMP WHERE $cle = ? AND supprime_le IS NULL";
            $requete = $this->db->prepare($sql);
            $requete->execute([$id]);
            if ($requete->rowCount() !== 1) {
                throw new DomainException('Cet élément a déjà été modifié ou supprimé.');
            }
            $this->db->commit();
        } catch (Throwable $erreur) {
            $this->db->rollBack();
            throw $erreur;
        }
    }

    // Remet un élément archivé dans les listes actives.
    // Règle des données liées : seul l'élément choisi est restauré (une catégorie ne
    // restaure pas ses produits) ; un produit ne revient que si sa catégorie est active.
    public function restaurer(string $type, int $id): void
    {
        if ($type === 'produits') {
            $requete = $this->db->prepare(
                'SELECT c.nom FROM "Product" p JOIN "Category" c ON c.id_categorie = p.id_categorie
                 WHERE p.id_produit = ? AND c.supprime_le IS NOT NULL'
            );
            $requete->execute([$id]);
            $categorie = $requete->fetchColumn();
            if ($categorie !== false) {
                throw new DomainException('Restaurez d’abord sa catégorie « ' . $categorie . ' ».');
            }
        }
        [$table, $cle] = self::TABLES[$type];
        $requete = $this->db->prepare("UPDATE $table SET supprime_le = NULL WHERE $cle = ? AND supprime_le IS NOT NULL");
        $requete->execute([$id]);
        if ($requete->rowCount() !== 1) {
            throw new DomainException('Cet élément a déjà été restauré ou effacé.');
        }
    }

    private function verifierLiens(string $type, int $id, bool $definitif): void
    {
        if ($type === 'clients' && !$definitif) {
            return;
        }
        [$sql, $motif] = match ($type) {
            'clients' => ['SELECT 1 FROM "Order" WHERE id_client = ?', 'Ce client possède des commandes.'],
            'produits' => $definitif
                ? ['SELECT 1 FROM OrderLine WHERE id_produit = ?', 'Ce produit figure dans une commande.']
                : ["SELECT 1 FROM OrderLine l JOIN \"Order\" o ON o.id_commande = l.id_commande
                    JOIN Statut s ON s.id_statut = o.id_statut WHERE l.id_produit = ? AND s.code = 'draft'",
                    'Ce produit figure dans un brouillon. Retirez-le du brouillon ou traitez la commande avant de continuer.'],
            'categories' => ['SELECT 1 FROM Product WHERE id_categorie = ?' . ($definitif ? '' : ' AND supprime_le IS NULL'),
                $definitif ? 'Des produits, éventuellement archivés, utilisent cette catégorie.' : 'Déplacez ou archivez les produits actifs de cette catégorie.'],
            'ingredients' => ['SELECT 1 FROM ProductIngredient WHERE id_ingredient = ?', 'Cet ingrédient fait partie d’une recette.'],
        };
        $requete = $this->db->prepare($sql);
        $requete->execute([$id]);
        if ($requete->fetchColumn()) {
            throw new DomainException($motif);
        }
    }
}

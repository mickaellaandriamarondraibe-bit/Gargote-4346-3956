<?php

class Commande
{
    public function __construct(private PDO $db)
    {
    }

    public function clients(): array
    {
        return $this->db->query(
            'SELECT id_client, nom_complet FROM "Customer"
             WHERE supprime_le IS NULL ORDER BY nom_complet'
        )->fetchAll();
    }

    public function produits(): array
    {
        return $this->db->query(
            'SELECT id_produit, nom, prix FROM "Product"
             WHERE supprime_le IS NULL AND disponible = 1 ORDER BY nom'
        )->fetchAll();
    }

    public function creer(int $idClient, int $idUtilisateur, array $lignes): int
    {
        $this->db->beginTransaction();

        $this->db->prepare(
            'INSERT INTO "Order" (id_client, id_utilisateur, id_statut, date_commande)
             VALUES (?, ?, (SELECT id_statut FROM "Statut" WHERE code = \'draft\'), datetime(\'now\', \'localtime\'))'
        )->execute([$idClient, $idUtilisateur]);
        $idCommande = (int) $this->db->lastInsertId();

        // Une ligne par produit ; le prix du produit est copié dans la ligne.
        $ajouterLigne = $this->db->prepare(
            'INSERT INTO "OrderLine" (id_commande, id_produit, quantite, prix_unitaire)
             SELECT ?, id_produit, ?, prix FROM "Product" WHERE id_produit = ?'
        );
        foreach ($lignes as $idProduit => $quantite) {
            $ajouterLigne->execute([$idCommande, $quantite, $idProduit]);
        }

        // Total = somme des quantités × prix unitaires.
        $this->db->prepare(
            'UPDATE "Order" SET montant_total =
                (SELECT SUM(quantite * prix_unitaire) FROM "OrderLine" WHERE id_commande = ?)
             WHERE id_commande = ?'
        )->execute([$idCommande, $idCommande]);

        $this->db->commit();

        return $idCommande;
    }
}

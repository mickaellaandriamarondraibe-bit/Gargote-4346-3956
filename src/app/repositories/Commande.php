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

    // Les commandes, les plus récentes en premier (seulement celles de $idUtilisateur s'il est donné).
    public function lister(?int $idUtilisateur = null): array
    {
        $requete = $this->db->prepare(
            'SELECT o.id_commande, o.date_commande, o.montant_total,
                    c.nom_complet AS client, s.code AS statut, s.libelle AS statut_libelle
             FROM "Order" o
             JOIN "Customer" c ON c.id_client = o.id_client
             JOIN "Statut" s ON s.id_statut = o.id_statut
             WHERE ? IS NULL OR o.id_utilisateur = ?
             ORDER BY o.date_commande DESC, o.id_commande DESC'
        );
        $requete->execute([$idUtilisateur, $idUtilisateur]);

        return $requete->fetchAll();
    }

    public function trouver(int $idCommande): ?array
    {
        $requete = $this->db->prepare(
            'SELECT o.id_commande, o.id_utilisateur, o.montant_total, c.nom_complet AS client, s.code AS statut, s.libelle AS statut_libelle
             FROM "Order" o
             JOIN "Customer" c ON c.id_client = o.id_client
             JOIN "Statut" s ON s.id_statut = o.id_statut
             WHERE o.id_commande = ?'
        );
        $requete->execute([$idCommande]);

        return $requete->fetch() ?: null;
    }

    // Lignes de la commande : [id_produit => quantité]
    public function lignes(int $idCommande): array
    {
        $requete = $this->db->prepare(
            'SELECT id_produit, quantite FROM "OrderLine" WHERE id_commande = ? ORDER BY id_ligne_commande'
        );
        $requete->execute([$idCommande]);

        return $requete->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    // Lignes à afficher sur la page de la commande, avec le nom du produit.
    public function lignesDetail(int $idCommande): array
    {
        $requete = $this->db->prepare(
            'SELECT p.nom, c.nom AS categorie, l.quantite, l.prix_unitaire
             FROM "OrderLine" l
             JOIN "Product" p ON p.id_produit = l.id_produit
             JOIN "Category" c ON c.id_categorie = p.id_categorie
             WHERE l.id_commande = ? ORDER BY l.id_ligne_commande'
        );
        $requete->execute([$idCommande]);

        return $requete->fetchAll();
    }

    public function changerStatut(int $idCommande, string $code): void
    {
        $this->db->prepare(
            'UPDATE "Order" SET id_statut = (SELECT id_statut FROM "Statut" WHERE code = ?) WHERE id_commande = ?'
        )->execute([$code, $idCommande]);
    }

    // Garde une trace de l'annulation (qui, quelle commande, quand) dans AuditLog.
    public function noterAnnulation(int $idCommande, int $idUtilisateur): void
    {
        $this->db->prepare(
            'INSERT INTO "AuditLog" (id_utilisateur, action, type_entite, id_entite, details, date_action) VALUES (?, ?, ?, ?, ?, ?)'
        )->execute([$idUtilisateur, 'annulation_commande', 'Order', $idCommande, 'Commande numéro ' . $idCommande . ' annulée', date('Y-m-d H:i:s')]);
    }

    public function creer(int $idClient, int $idUtilisateur, array $lignes): int
    {
        $this->db->beginTransaction();

        $this->db->prepare(
            'INSERT INTO "Order" (id_client, id_utilisateur, id_statut, date_commande)
             VALUES (?, ?, (SELECT id_statut FROM "Statut" WHERE code = \'draft\'), datetime(\'now\', \'localtime\'))'
        )->execute([$idClient, $idUtilisateur]);
        $idCommande = (int) $this->db->lastInsertId();

        foreach ($lignes as $idProduit => $quantite) {
            $this->ajouterLigne($idCommande, $idProduit, $quantite);
        }
        $this->recalculerTotal($idCommande);

        $this->db->commit();

        return $idCommande;
    }

    // $lignes = nouvelles lignes [id_produit => quantité]
    public function modifierLignes(int $idCommande, array $lignes): void
    {
        $this->db->beginTransaction();
        $anciennes = $this->lignes($idCommande);

        // Produits retirés de la commande.
        foreach ($anciennes as $idProduit => $quantite) {
            if (!isset($lignes[$idProduit])) {
                $this->db->prepare('DELETE FROM "OrderLine" WHERE id_commande = ? AND id_produit = ?')
                    ->execute([$idCommande, $idProduit]);
            }
        }

        foreach ($lignes as $idProduit => $quantite) {
            if (isset($anciennes[$idProduit])) {
                // Produit déjà présent : on change la quantité, le prix copié ne bouge pas.
                $this->db->prepare('UPDATE "OrderLine" SET quantite = ? WHERE id_commande = ? AND id_produit = ?')
                    ->execute([$quantite, $idCommande, $idProduit]);
            } else {
                $this->ajouterLigne($idCommande, $idProduit, $quantite);
            }
        }

        $this->recalculerTotal($idCommande);
        $this->db->commit();
    }

    // Le prix du produit est copié dans la ligne.
    private function ajouterLigne(int $idCommande, int $idProduit, int $quantite): void
    {
        $this->db->prepare(
            'INSERT INTO "OrderLine" (id_commande, id_produit, quantite, prix_unitaire)
             SELECT ?, id_produit, ?, prix FROM "Product" WHERE id_produit = ?'
        )->execute([$idCommande, $quantite, $idProduit]);
    }

    // Total = somme des quantités × prix unitaires.
    private function recalculerTotal(int $idCommande): void
    {
        $this->db->prepare(
            'UPDATE "Order" SET montant_total =
                (SELECT COALESCE(SUM(quantite * prix_unitaire), 0) FROM "OrderLine" WHERE id_commande = ?)
             WHERE id_commande = ?'
        )->execute([$idCommande, $idCommande]);
    }
}

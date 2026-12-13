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

    public function lister(?int $idUtilisateur = null, int $limite = 10, int $decalage = 0,
        string $tri = 'date', string $ordre = 'desc', array $filtres = []): array
    {
        $colonnes = [
            'numero' => 'o.id_commande', 'date' => 'o.date_commande',
            'client' => 'c.nom_complet COLLATE NOCASE', 'statut' => 's.libelle COLLATE NOCASE',
            'total' => 'o.montant_total',
        ];
        $colonne = $colonnes[$tri] ?? $colonnes['date'];
        $sens = $ordre === 'asc' ? 'ASC' : 'DESC';
        [$source, $params] = $this->source($filtres, $idUtilisateur);
        $requete = $this->db->prepare(
            'SELECT o.id_commande, o.date_commande, o.montant_total,
                    c.nom_complet AS client, s.code AS statut, s.libelle AS statut_libelle '
            . $source . " ORDER BY $colonne $sens, o.id_commande DESC LIMIT :limite OFFSET :decalage"
        );
        foreach ($params as $cle => $valeur) {
            $requete->bindValue($cle, $valeur);
        }
        $requete->bindValue(':limite', $limite, PDO::PARAM_INT);
        $requete->bindValue(':decalage', $decalage, PDO::PARAM_INT);
        $requete->execute();

        return $requete->fetchAll();
    }

    public function compter(array $filtres = [], ?int $idUtilisateur = null): int
    {
        [$source, $params] = $this->source($filtres, $idUtilisateur);
        $requete = $this->db->prepare('SELECT COUNT(*) ' . $source);
        $requete->execute($params);

        return (int) $requete->fetchColumn();
    }

    // Les lignes et le compteur utilisent exactement les mêmes critères.
    private function source(array $filtres, ?int $idUtilisateur = null): array
    {
        $sql = 'FROM "Order" o
                JOIN "Customer" c ON c.id_client = o.id_client
                JOIN "Statut" s ON s.id_statut = o.id_statut
                WHERE 1 = 1';
        $params = [];
        if ($idUtilisateur !== null) {
            $sql .= ' AND o.id_utilisateur = :utilisateur';
            $params[':utilisateur'] = $idUtilisateur;
        }
        if (isset($filtres['statut'])) {
            $sql .= ' AND s.code = :statut';
            $params[':statut'] = $filtres['statut'];
        }
        if (isset($filtres['date'])) {
            $sql .= ' AND date(o.date_commande) = :jour';
            $params[':jour'] = $filtres['date'];
        }
        if (isset($filtres['retard'])) {
            $sql .= ' AND s.code IN (\'draft\', \'validated\')
                      AND o.date_commande < datetime(\'now\', \'localtime\', :retard)';
            $params[':retard'] = '-' . $filtres['retard'] . ' hours';
        }
        if (isset($filtres['q'])) {
            $sql .= ' AND (instr(lower(c.nom_complet), lower(:q)) > 0 OR instr(lower(s.libelle), lower(:q)) > 0 OR instr(lower(o.id_commande), lower(:q)) > 0)';
            $params[':q'] = $filtres['q'];
        }

        return [$sql, $params];
    }

    // Historique des statuts, du plus ancien au plus récent.
    public function historique(int $idCommande): array
    {
        $requete = $this->db->prepare(
            'SELECT h.date_changement, a.libelle AS ancien, n.libelle AS nouveau, u.nom_complet AS auteur
             FROM "OrderStatusHistory" h
             JOIN "Statut" a ON a.id_statut = h.id_ancien_statut
             JOIN "Statut" n ON n.id_statut = h.id_nouveau_statut
             LEFT JOIN "User" u ON u.id_utilisateur = h.id_utilisateur
             WHERE h.id_commande = ?
             ORDER BY h.date_changement, h.id_historique'
        );
        $requete->execute([$idCommande]);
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

    // Change le statut et note le changement dans l'historique (les deux ou aucun).
    public function changerStatut(int $idCommande, string $code, int $idUtilisateur): void
    {
        $this->db->beginTransaction();

        $this->db->prepare(
            'INSERT INTO "OrderStatusHistory" (id_commande, id_ancien_statut, id_nouveau_statut, id_utilisateur, date_changement)
             SELECT id_commande, id_statut, (SELECT id_statut FROM "Statut" WHERE code = ?), ?, datetime(\'now\', \'localtime\')
             FROM "Order" WHERE id_commande = ?'
        )->execute([$code, $idUtilisateur, $idCommande]);

        $this->db->prepare(
            'UPDATE "Order" SET id_statut = (SELECT id_statut FROM "Statut" WHERE code = ?) WHERE id_commande = ?'
        )->execute([$code, $idCommande]);

        $this->db->commit();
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

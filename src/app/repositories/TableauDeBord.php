<?php

class TableauDeBord
{
    public function __construct(private PDO $db)
    {
    }

    // Commandes passées depuis $debut (AAAA-MM-JJ), les plus récentes en premier.
    public function commandesDepuis(string $debut): array
    {
        $requete = $this->db->prepare(
            'SELECT o.id_commande, o.date_commande, o.montant_total,
                    c.nom_complet AS client, s.code AS statut, s.libelle AS statut_libelle
             FROM "Order" o
             JOIN "Customer" c ON c.id_client = o.id_client
             JOIN "Statut" s ON s.id_statut = o.id_statut
             WHERE date(o.date_commande) >= ?
             ORDER BY o.date_commande DESC, o.id_commande DESC'
        );
        $requete->execute([$debut]);

        return $requete->fetchAll();
    }

    // Commandes en attente : brouillons et validées, pas encore livrées (toutes dates).
    public function commandesEnAttente(): int
    {
        return (int) $this->db->query(
            'SELECT COUNT(*)
             FROM "Order" o
             JOIN "Statut" s ON s.id_statut = o.id_statut
             WHERE s.code IN (\'draft\', \'validated\')'
        )->fetchColumn();
    }

    // Produits actifs dont le stock est inférieur ou égal au seuil, les plus bas en premier.
    public function stockBas(int $seuil): array
    {
        $requete = $this->db->prepare(
            'SELECT id_produit, nom, stock
             FROM "Product"
             WHERE supprime_le IS NULL AND stock <= ?
             ORDER BY stock, nom'
        );
        $requete->execute([$seuil]);

        return $requete->fetchAll();
    }

    // Commandes pas encore livrées (brouillon ou validée) passées depuis plus de $heures heures.
    // Avec $idUtilisateur : seulement les commandes créées par cet utilisateur.
    public function commandesEnRetard(int $heures, ?int $idUtilisateur = null): array
    {
        $requete = $this->db->prepare(
            'SELECT o.id_commande, o.date_commande, c.nom_complet AS client, s.libelle AS statut_libelle
             FROM "Order" o
             JOIN "Customer" c ON c.id_client = o.id_client
             JOIN "Statut" s ON s.id_statut = o.id_statut
             WHERE s.code IN (\'draft\', \'validated\')
               AND o.date_commande < datetime(\'now\', \'localtime\', ?)
               AND (? IS NULL OR o.id_utilisateur = ?)
             ORDER BY o.date_commande'
        );
        $requete->execute(['-' . $heures . ' hours', $idUtilisateur, $idUtilisateur]);

        return $requete->fetchAll();
    }

    // Chiffre d'affaires de chaque jour depuis $debut : [AAAA-MM-JJ => total]
    public function chiffreAffairesParJour(string $debut): array
    {
        $requete = $this->db->prepare(
            'SELECT date(o.date_commande) AS jour, SUM(o.montant_total)
             FROM "Order" o
             JOIN "Statut" s ON s.id_statut = o.id_statut
             WHERE date(o.date_commande) >= ?
               AND s.code IN (\'validated\', \'delivered\')
             GROUP BY jour'
        );
        $requete->execute([$debut]);

        return $requete->fetchAll(PDO::FETCH_KEY_PAIR);
    }
}

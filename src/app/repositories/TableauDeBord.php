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

    // Chiffre d'affaires depuis $debut : total des commandes validées ou livrées (ni brouillon, ni annulée).
    public function chiffreAffairesDepuis(string $debut): float
    {
        $requete = $this->db->prepare(
            'SELECT COALESCE(SUM(o.montant_total), 0)
             FROM "Order" o
             JOIN "Statut" s ON s.id_statut = o.id_statut
             WHERE date(o.date_commande) >= ?
               AND s.code IN (\'validated\', \'delivered\')'
        );
        $requete->execute([$debut]);

        return (float) $requete->fetchColumn();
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

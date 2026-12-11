<?php

class TableauDeBord
{
    public function __construct(private PDO $db)
    {
    }

    // Commandes passées aujourd'hui, les plus récentes en premier.
    public function commandesDuJour(): array
    {
        return $this->db->query(
            'SELECT o.id_commande, o.date_commande, o.montant_total,
                    c.nom_complet AS client, s.code AS statut, s.libelle AS statut_libelle
             FROM "Order" o
             JOIN "Customer" c ON c.id_client = o.id_client
             JOIN "Statut" s ON s.id_statut = o.id_statut
             WHERE date(o.date_commande) = date(\'now\', \'localtime\')
             ORDER BY o.date_commande DESC, o.id_commande DESC'
        )->fetchAll();
    }

    // Chiffre d'affaires du jour : total des commandes validées ou livrées (ni brouillon, ni annulée).
    public function chiffreAffairesDuJour(): float
    {
        return (float) $this->db->query(
            'SELECT COALESCE(SUM(o.montant_total), 0)
             FROM "Order" o
             JOIN "Statut" s ON s.id_statut = o.id_statut
             WHERE date(o.date_commande) = date(\'now\', \'localtime\')
               AND s.code IN (\'validated\', \'delivered\')'
        )->fetchColumn();
    }
}

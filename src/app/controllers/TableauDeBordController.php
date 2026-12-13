<?php

class TableauDeBordController
{
    // Périodes proposées : code => [nombre de jours avant aujourd'hui, texte affiché]
    private const PERIODES = [
        'jour' => [0, "Aujourd'hui"],
        '7j' => [6, '7 derniers jours'],
        '30j' => [29, '30 derniers jours'],
    ];

    // Alerte de stock bas : un produit est signalé quand il en reste 10 ou moins.
    private const SEUIL_STOCK_BAS = 10;

    // Alerte de retard : commande pas encore livrée, passée depuis plus de 2 heures.
    private const DELAI_RETARD_HEURES = 2;

    public function index(): void
    {
        if (!Autorisation::roles(['gestionnaire', 'administrateur'])) {
            return;
        }

        $periode = $_GET['periode'] ?? 'jour';
        if (!isset(self::PERIODES[$periode])) {
            $periode = 'jour';
        }
        $debut = date('Y-m-d', strtotime('-' . self::PERIODES[$periode][0] . ' days'));

        $tableau = new TableauDeBord(Flight::db());

        // Graphique : un jour par barre, au moins 7 jours, 0 Ar pour les jours sans vente.
        $nbJours = max(self::PERIODES[$periode][0], 6);
        $ventes = $tableau->chiffreAffairesParJour(date('Y-m-d', strtotime("-$nbJours days")));
        $graphique = [];
        for ($i = $nbJours; $i >= 0; $i--) {
            $jour = date('Y-m-d', strtotime("-$i days"));
            $graphique[$jour] = (float) ($ventes[$jour] ?? 0);
        }

        // Les cartes sont calculées sur les mêmes lignes que le tableau : les totaux sont forcément identiques.
        $commandes = $tableau->commandesDepuis($debut);
        $chiffreAffaires = 0;
        foreach ($commandes as $c) {
            if (in_array($c['statut'], ['validated', 'delivered'])) {
                $chiffreAffaires += $c['montant_total'];
            }
        }

        Flight::render('tableau-de-bord/index', [
            'periodes' => self::PERIODES,
            'periode' => $periode,
            'commandes' => $commandes,
            'chiffreAffaires' => $chiffreAffaires,
            'enAttente' => $tableau->commandesEnAttente(),
            'graphique' => $graphique,
            'stockBas' => $tableau->stockBas(self::SEUIL_STOCK_BAS),
            'seuilStock' => self::SEUIL_STOCK_BAS,
            'enRetard' => $tableau->commandesEnRetard(self::DELAI_RETARD_HEURES),
            'delaiRetard' => self::DELAI_RETARD_HEURES,
        ]);
    }
}

<?php

class TableauDeBordController
{
    // Périodes proposées : code => [nombre de jours avant aujourd'hui, texte affiché]
    private const PERIODES = [
        'jour' => [0, "Aujourd'hui"],
        '7j' => [6, '7 derniers jours'],
        '30j' => [29, '30 derniers jours'],
    ];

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

        Flight::render('tableau-de-bord/index', [
            'periodes' => self::PERIODES,
            'periode' => $periode,
            'commandes' => $tableau->commandesDepuis($debut),
            'chiffreAffaires' => $tableau->chiffreAffairesDepuis($debut),
            'enAttente' => $tableau->commandesEnAttente(),
        ]);
    }
}

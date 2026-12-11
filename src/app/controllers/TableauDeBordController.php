<?php

class TableauDeBordController
{
    public function index(): void
    {
        if (!Autorisation::roles(['gestionnaire', 'administrateur'])) {
            return;
        }

        $tableau = new TableauDeBord(Flight::db());

        Flight::render('tableau-de-bord/index', [
            'commandesDuJour' => $tableau->commandesDuJour(),
            'chiffreAffaires' => $tableau->chiffreAffairesDuJour(),
        ]);
    }
}

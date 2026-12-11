<?php

class TableauDeBordController
{
    public function index(): void
    {
        if (!Autorisation::roles(['gestionnaire', 'administrateur'])) {
            return;
        }

        Flight::render('tableau-de-bord/index', [
            'commandesDuJour' => (new TableauDeBord(Flight::db()))->commandesDuJour(),
        ]);
    }
}

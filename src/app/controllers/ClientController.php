<?php

class ClientController
{
    private const CLIENTS_PAR_PAGE = 10;

    public function index(): void
    {
        $schemaPath = __DIR__ . '/../../database/schema.sql';
        $clientModel = $this->creerModele(is_file($schemaPath));
        $nombreClients = $clientModel->compter();
        $nombrePages = max(1, (int) ceil($nombreClients / self::CLIENTS_PAR_PAGE));

        $pageDemandee = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
        if ($pageDemandee === false || $pageDemandee === null) {
            $pageDemandee = 1;
        }
        $page = max(1, min($pageDemandee ?: 1, $nombrePages));
        $decalage = ($page - 1) * self::CLIENTS_PAR_PAGE;

        Flight::render('client/index', [
            'clients' => $clientModel->lister(self::CLIENTS_PAR_PAGE, $decalage),
            'page' => $page,
            'nombrePages' => $nombrePages,
            'nombreClients' => $nombreClients,
            'premierResultat' => $nombreClients === 0 ? 0 : $decalage + 1,
            'dernierResultat' => min($decalage + self::CLIENTS_PAR_PAGE, $nombreClients),
            'modeDemo' => !is_file($schemaPath),
        ]);
    }

    public function show(string $id): void
    {
        if (!ctype_digit($id) || (int) $id < 1) {
            $this->afficherIntrouvable();
            return;
        }

        $schemaDisponible = is_file(__DIR__ . '/../../database/schema.sql');
        $client = $this->creerModele($schemaDisponible)->trouverParId((int) $id);

        if ($client === null) {
            $this->afficherIntrouvable();
            return;
        }

        Flight::render('client/show', [
            'client' => $client,
            'modeDemo' => !$schemaDisponible,
        ]);
    }

    private function creerModele(bool $schemaDisponible): Client
    {
        return $schemaDisponible ? new Client(Flight::db()) : new Client();
    }

    private function afficherIntrouvable(): void
    {
        Flight::response()->status(404);
        Flight::render('client/not-found');
    }
}

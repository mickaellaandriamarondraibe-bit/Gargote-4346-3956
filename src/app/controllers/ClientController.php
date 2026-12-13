<?php

class ClientController
{
    private const CLIENTS_PAR_PAGE = 10;

    public function index(): void
    {
        if (!$this->autoriserConsultation()) {
            return;
        }

        $clientModel = $this->creerModele();

        $texte = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
        $filtres = $texte === '' ? [] : ['q' => $texte];

        // Colonnes de tri autorisées dans l'URL.
        $trisAutorises = ['nom', 'email', 'telephone'];

        $triDemande = $_GET['tri'] ?? 'nom';
        $tri = in_array($triDemande, $trisAutorises, true)
            ? $triDemande
            : 'nom';

        // Seules les valeurs asc et desc sont acceptées.
        $ordreDemande = is_string($_GET['ordre'] ?? null) ? strtolower($_GET['ordre']) : 'asc';
        $ordre = in_array($ordreDemande, ['asc', 'desc'], true)
            ? $ordreDemande
            : 'asc';

        // La pagination reste indépendante du tri.
        $nombreClients = $clientModel->compter($filtres);
        $nombrePages = max(
            1,
            (int) ceil($nombreClients / self::CLIENTS_PAR_PAGE)
        );

        $pageDemandee = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);

        if ($pageDemandee === false || $pageDemandee === null) {
            $pageDemandee = 1;
        }

        $page = max(1, min($pageDemandee ?: 1, $nombrePages));
        $decalage = ($page - 1) * self::CLIENTS_PAR_PAGE;

        Flight::render('client/index', [
            'clients' => $clientModel->lister(
                self::CLIENTS_PAR_PAGE,
                $decalage,
                $tri,
                $ordre,
                $filtres
            ),
            'page' => $page,
            'nombrePages' => $nombrePages,
            'nombreClients' => $nombreClients,
            'premierResultat' => $nombreClients === 0
                ? 0
                : $decalage + 1,
            'dernierResultat' => min(
                $decalage + self::CLIENTS_PAR_PAGE,
                $nombreClients
            ),
            'filtres' => $filtres,
            'triActuel' => $tri,
            'ordreActuel' => $ordre,
            'flash' => $this->lireFlash(),
            'peutSupprimer' => $this->peutSupprimer(),
        ]);
    }

    public function show(string $id): void
    {
        if (!$this->autoriserConsultation()) {
            return;
        }

        $idClient = $this->idValide($id);
        if ($idClient === null) {
            $this->afficherIntrouvable();
            return;
        }

        $client = $this->creerModele()->trouverParId($idClient);

        if ($client === null) {
            $this->afficherIntrouvable();
            return;
        }

        Flight::render('client/show', [
            'client' => $client,
            'flash' => $this->lireFlash(),
            'peutSupprimer' => $this->peutSupprimer(),
        ]);
    }

    public function nouveau(): void
    {
        if (!$this->autoriserModification()) {
            return;
        }

        $this->afficherFormulaire('creation', [
            'nom' => '',
            'e_mail' => '',
            'num_tel' => '',
        ]);
    }

    public function creer(): void
    {
        if (!$this->autoriserModification()) {
            return;
        }

        if (!$this->verifierJetonCsrf()) {
            return;
        }
        // Même formulaire renvoyé (réessai) : on montre l'élément déjà créé au lieu d'en créer un autre.
        if ($dejaCree = EnvoiUnique::dejaTraite()) {
            Flight::redirect($dejaCree);
            return;
        }
        $donnees = $this->donneesSoumises();
        $clientModel = $this->creerModele();
        $erreurs = $this->valider($donnees);
        if ($erreurs === []) {
            $erreurs = $clientModel->coordonneesDejaUtilisees(
                $donnees['num_tel'],
                $donnees['e_mail']
            );
        }

        if ($erreurs !== []) {
            Flight::response()->status(422);
            $this->afficherFormulaire('creation', $donnees, $erreurs);
            return;
        }

        $idClient = $clientModel->creer($donnees);
        EnvoiUnique::memoriser('/clients/' . $idClient);
        $this->definirFlash('Le client a été créé.');
        Flight::redirect('/clients/' . $idClient);
    }

    public function modifierFormulaire(string $id): void
    {
        if (!$this->autoriserModification()) {
            return;
        }

        $idClient = $this->idValide($id);
        $client = $idClient === null ? null : $this->creerModele()->trouverParId($idClient);

        if ($client === null) {
            $this->afficherIntrouvable();
            return;
        }

        $this->afficherFormulaire('modification', $client, [], $idClient);
    }

    public function modifier(string $id): void
    {
        if (!$this->autoriserModification()) {
            return;
        }

        if (!$this->verifierJetonCsrf()) {
            return;
        }
        $idClient = $this->idValide($id);
        $clientModel = $this->creerModele();
        $client = $idClient === null ? null : $clientModel->trouverParId($idClient);

        if ($client === null) {
            $this->afficherIntrouvable();
            return;
        }

        $donnees = $this->donneesSoumises();
        $erreurs = $this->valider($donnees);
        if ($erreurs === []) {
            $erreurs = $clientModel->coordonneesDejaUtilisees(
                $donnees['num_tel'],
                $donnees['e_mail'],
                $idClient
            );
        }
        if ($erreurs !== []) {
            Flight::response()->status(422);
            $this->afficherFormulaire('modification', $donnees, $erreurs, $idClient);
            return;
        }

        if (!$clientModel->modifier($idClient, $donnees)) {
            $this->afficherIntrouvable();
            return;
        }

        $this->definirFlash('Les modifications ont été enregistrées.');
        Flight::redirect('/clients/' . $idClient);
    }

    public function confirmerSuppression(string $id): void
    {
        if (!$this->autoriserSuppression()) {
            return;
        }

        $idClient = $this->idValide($id);
        $client = $idClient === null ? null : $this->creerModele()->trouverParId($idClient);

        if ($client === null) {
            $this->afficherIntrouvable();
            return;
        }

        Flight::render('client/delete-confirmation', [
            'client' => $client,
            'jetonCsrf' => $this->jetonCsrf(),
        ]);
    }

    public function supprimer(string $id): void
    {
        if (!$this->autoriserSuppression()) {
            return;
        }

        if (!$this->verifierJetonCsrf()) {
            return;
        }
        $idClient = $this->idValide($id);
        if ($idClient === null || !$this->creerModele()->supprimer($idClient)) {
            $this->afficherIntrouvable();
            return;
        }

        Journal::noter('suppression_logique', 'clients', $idClient);
        $this->definirFlash('Le client a été supprimé.');
        Flight::redirect('/clients');
    }

    private function afficherFormulaire(
        string $mode,
        array $client,
        array $erreurs = [],
        ?int $idClient = null
    ): void {
        Flight::render('client/form', [
            'mode' => $mode,
            'client' => $client,
            'erreurs' => $erreurs,
            'idClient' => $idClient,
            'jetonCsrf' => $this->jetonCsrf(),
        ]);
    }

    /** @return array{nom: string, e_mail: string, num_tel: string} */
    private function donneesSoumises(): array
    {
        return [
            'nom' => trim((string) ($_POST['nom'] ?? '')),
            'e_mail' => trim((string) ($_POST['e_mail'] ?? '')),
            'num_tel' => trim((string) ($_POST['num_tel'] ?? '')),
        ];
    }

    /** @param array{nom: string, e_mail: string, num_tel: string} $donnees
     *  @return array<string, string>
     */
    private function valider(array $donnees): array
    {
        $erreurs = [];

        if (strlen($donnees['nom']) < 2) {
            $erreurs['nom'] = 'Le nom doit contenir au moins deux caractères.';
        } elseif (strlen($donnees['nom']) > 100) {
            $erreurs['nom'] = 'Le nom ne doit pas dépasser 100 caractères.';
        }

        if ($donnees['e_mail'] !== '' && filter_var($donnees['e_mail'], FILTER_VALIDATE_EMAIL) === false) {
            $erreurs['e_mail'] = 'Saisissez une adresse e-mail valide.';
        } elseif (strlen($donnees['e_mail']) > 254) {
            $erreurs['e_mail'] = 'L’adresse e-mail ne doit pas dépasser 254 caractères.';
        }

        if ($donnees['num_tel'] === '') {
            $erreurs['num_tel'] = 'Le numéro de téléphone est obligatoire.';
        } elseif (strlen($donnees['num_tel']) > 30) {
            $erreurs['num_tel'] = 'Le numéro ne doit pas dépasser 30 caractères.';
        } elseif ($donnees['num_tel'] !== '' && preg_match('/^[0-9+().\s-]+$/', $donnees['num_tel']) !== 1) {
            $erreurs['num_tel'] = 'Utilisez uniquement des chiffres, espaces et signes + ( ) -.';
        }

        return $erreurs;
    }

    private function verifierJetonCsrf(): bool
    {
        if (!Csrf::verifier($_POST['_csrf'] ?? null)) {
            Flight::response()->status(403);
            Flight::render('client/forbidden');
            return false;
        }

        return true;
    }

    private function jetonCsrf(): string
    {
        return Csrf::token();
    }

    private function definirFlash(string $message): void
    {
        $this->demarrerSession();
        $_SESSION['flash_client'] = $message;
    }

    private function lireFlash(): ?string
    {
        $this->demarrerSession();
        $message = $_SESSION['flash_client'] ?? null;
        unset($_SESSION['flash_client']);

        return is_string($message) ? $message : null;
    }

    private function creerModele(): Client
    {
        return new Client(Flight::db());
    }

    private function demarrerSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    private function idValide(string $id): ?int
    {
        if ($id === '' || !ctype_digit($id) || (int) $id < 1) {
            return null;
        }

        return (int) $id;
    }

    private function afficherIntrouvable(): void
    {
        Flight::response()->status(404);
        Flight::render('client/not-found');
    }

    private function autoriserConsultation(): bool
    {
        return Autorisation::roles(['utilisateur', 'gestionnaire', 'administrateur']);
    }

    private function autoriserModification(): bool
    {
        return Autorisation::roles(['utilisateur', 'gestionnaire', 'administrateur']);
    }

    private function autoriserSuppression(): bool
    {
        return Autorisation::roles(['gestionnaire', 'administrateur']);
    }

    private function peutSupprimer(): bool
    {
        $role = $_SESSION['utilisateur']['role'] ?? null;
        return in_array($role, ['gestionnaire', 'administrateur'], true);
    }
}

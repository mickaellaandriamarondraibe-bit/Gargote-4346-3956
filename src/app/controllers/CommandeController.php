<?php

class CommandeController
{
    // Changements de statut autorisés : statut actuel => [statut suivant => texte du bouton]
    private const TRANSITIONS = [
        'draft' => ['validated' => 'Valider', 'cancelled' => 'Annuler la commande'],
        'validated' => ['delivered' => 'Marquer livrée', 'cancelled' => 'Annuler la commande'],
        'delivered' => [],
        'cancelled' => [],
    ];

    // Rôles qui peuvent changer le statut d'une commande (toutes les transitions ci-dessus).
    private const ROLES_STATUT = ['gestionnaire', 'administrateur'];

    public function index(): void
    {
        if (!Autorisation::roles(['utilisateur', 'gestionnaire', 'administrateur'])) {
            return;
        }

        $message = $_SESSION['flash_commande'] ?? null;
        unset($_SESSION['flash_commande']);

        // L'utilisateur ne voit que ses propres commandes.
        $estUtilisateur = $_SESSION['utilisateur']['role'] === 'utilisateur';

        $texte = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
        $filtres = $texte === '' ? [] : ['q' => $texte];
        $statuts = ['draft' => 'Brouillon', 'validated' => 'Validée',
            'delivered' => 'Livrée', 'cancelled' => 'Annulée'];
        $statut = $_GET['statut'] ?? '';
        if (is_string($statut) && isset($statuts[$statut])) {
            $filtres['statut'] = $statut;
        }
        $date = $_GET['date'] ?? '';
        if (is_string($date) && preg_match('/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/D', $date, $m)
            && checkdate((int) $m[2], (int) $m[3], (int) $m[1])) {
            $filtres['date'] = $date;
        }
        // Lien de l'alerte de retard du tableau de bord : /commandes?retard=2 (heures)
        $retard = filter_var($_GET['retard'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($retard !== false) {
            $filtres['retard'] = $retard;
        }

        $tri = $_GET['tri'] ?? 'date';
        if (!in_array($tri, ['numero', 'date', 'client', 'statut', 'total'], true)) {
            $tri = 'date';
        }
        $ordre = ($_GET['ordre'] ?? '') === 'asc' ? 'asc' : 'desc';
        $modele = new Commande(Flight::db());
        $idUtilisateur = $estUtilisateur ? (int) $_SESSION['utilisateur']['id'] : null;
        $total = $modele->compter($filtres, $idUtilisateur);
        $nombrePages = max(1, (int) ceil($total / 10));
        $page = max(1, min($nombrePages, filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT) ?: 1));

        Flight::render('commande/index', [
            'commandes' => $modele->lister($idUtilisateur, 10, ($page - 1) * 10, $tri, $ordre, $filtres),
            'page' => $page,
            'nombrePages' => $nombrePages,
            'total' => $total,
            'triActuel' => $tri,
            'ordreActuel' => $ordre,
            'statuts' => $statuts,
            'filtres' => $filtres,
            'peutCreer' => in_array($_SESSION['utilisateur']['role'], ['utilisateur', 'gestionnaire']),
            'message' => $message,
        ]);
    }

    public function show(string $id): void
    {
        if (!Autorisation::roles(['utilisateur', 'gestionnaire', 'administrateur'])) {
            return;
        }

        $commande = new Commande(Flight::db());
        $infos = $commande->trouver((int) $id);
        if ($infos === null) {
            Flight::response()->status(404);
            Flight::render('erreurs/404');
            return;
        }
        if ($this->pasSaCommande($infos)) {
            return;
        }

        $role = $_SESSION['utilisateur']['role'];
        $message = $_SESSION['flash_commande'] ?? null;
        unset($_SESSION['flash_commande']);

        Flight::render('commande/show', [
            'infos' => $infos,
            'lignes' => $commande->lignesDetail((int) $id),
            'historique' => $commande->historique((int) $id),
            // Boutons de statut : seulement pour les rôles autorisés.
            'actions' => in_array($role, self::ROLES_STATUT, true) ? self::TRANSITIONS[$infos['statut']] : [],
            'peutModifier' => $infos['statut'] === 'draft' && in_array($role, ['utilisateur', 'gestionnaire']),
            'message' => $message,
            'jetonCsrf' => Csrf::token(),
        ]);
    }

    public function changerStatut(string $id): void
    {
        // Contrôle côté serveur : rôle autorisé, puis transition autorisée (plus bas).
        if (!Autorisation::roles(self::ROLES_STATUT) || !$this->verifierCsrf()) {
            return;
        }

        $commande = new Commande(Flight::db());
        $infos = $commande->trouver((int) $id);
        if ($infos === null) {
            Flight::response()->status(404);
            Flight::render('erreurs/404');
            return;
        }

        $nouveau = (string) ($_POST['statut'] ?? '');
        if (!isset(self::TRANSITIONS[$infos['statut']][$nouveau])) {
            $_SESSION['flash_commande'] = 'Ce changement de statut n’est pas possible.';
        } elseif ($nouveau === 'validated' && $commande->lignes((int) $id) === []) {
            $_SESSION['flash_commande'] = 'Impossible de valider une commande sans produit.';
        } elseif ($nouveau === 'cancelled') {
            $commande->changerStatut((int) $id, $nouveau, (int) $_SESSION['utilisateur']['id']);
            Journal::noter('annulation_commande', 'Order', (int) $id, 'Commande n° ' . (int) $id . ' annulée');
            $_SESSION['flash_commande'] = 'La commande a été annulée.';
        } else {
            $commande->changerStatut((int) $id, $nouveau, (int) $_SESSION['utilisateur']['id']);
            $_SESSION['flash_commande'] = 'Le statut de la commande a été modifié.';
        }

        Flight::redirect('/commandes/' . (int) $id);
    }

    public function nouvelle(): void
    {
        if (!Autorisation::roles(['utilisateur', 'gestionnaire'])) {
            return;
        }

        $this->afficherFormulaire();
    }

    public function creer(): void
    {
        if (!Autorisation::roles(['utilisateur', 'gestionnaire']) || !$this->verifierCsrf()) {
            return;
        }
        // Même formulaire renvoyé (réessai) : on montre l'élément déjà créé au lieu d'en créer un autre.
        if ($dejaCree = EnvoiUnique::dejaTraite()) {
            Flight::redirect($dejaCree);
            return;
        }

        $commande = new Commande(Flight::db());
        $erreurs = [];

        $idClient = (int) ($_POST['id_client'] ?? 0);
        if (!in_array($idClient, array_column($commande->clients(), 'id_client'))) {
            $erreurs['client'] = 'Choisissez un client.';
        }
        $lignes = $this->lireLignes($commande, $erreurs);

        if ($erreurs !== []) {
            Flight::response()->status(422);
            $this->afficherFormulaire($erreurs);
            return;
        }

        $idCommande = $commande->creer($idClient, (int) $_SESSION['utilisateur']['id'], $lignes);
        EnvoiUnique::memoriser('/commandes/' . $idCommande);
        $_SESSION['flash_commande'] = 'La commande n° ' . $idCommande . ' a été créée.';
        Flight::redirect('/commandes/' . $idCommande);
    }

    public function modifier(string $id): void
    {
        if (!Autorisation::roles(['utilisateur', 'gestionnaire'])) {
            return;
        }

        $infos = $this->commandeModifiable((int) $id);
        if ($infos !== null) {
            $this->afficherFormulaire([], $infos);
        }
    }

    public function enregistrer(string $id): void
    {
        if (!Autorisation::roles(['utilisateur', 'gestionnaire']) || !$this->verifierCsrf()) {
            return;
        }

        $infos = $this->commandeModifiable((int) $id);
        if ($infos === null) {
            return;
        }

        $commande = new Commande(Flight::db());
        $erreurs = [];
        $lignes = $this->lireLignes($commande, $erreurs);

        if ($erreurs !== []) {
            Flight::response()->status(422);
            $this->afficherFormulaire($erreurs, $infos);
            return;
        }

        $commande->modifierLignes((int) $id, $lignes);
        $_SESSION['flash_commande'] = 'La commande a été modifiée et son total recalculé.';
        Flight::redirect('/commandes/' . (int) $id);
    }

    // Lignes envoyées par le formulaire, regroupées par produit : [id_produit => quantité]
    // Les erreurs sont rangées par champ ('client', 'ligne_0', 'lignes'...) pour les afficher à côté.
    private function lireLignes(Commande $commande, array &$erreurs): array
    {
        $idsProduits = array_column($commande->produits(), 'id_produit');
        $produitsChoisis = array_values((array) ($_POST['produits'] ?? []));
        $quantites = array_values((array) ($_POST['quantites'] ?? []));
        $lignes = [];

        foreach ($produitsChoisis as $i => $idProduit) {
            $idProduit = (int) $idProduit;
            $quantite = (int) ($quantites[$i] ?? 0);

            if ($idProduit === 0) {
                continue; // ligne laissée vide
            }
            if (!in_array($idProduit, $idsProduits) || $quantite < 1 || $quantite > 99) {
                $erreurs['ligne_' . $i] = 'Choisissez un produit et une quantité entre 1 et 99.';
                continue;
            }
            $lignes[$idProduit] = ($lignes[$idProduit] ?? 0) + $quantite;
        }

        if ($lignes === [] && $erreurs === []) {
            $erreurs['lignes'] = 'Ajoutez au moins un produit.';
        }

        return $lignes;
    }

    // La commande si elle existe et est encore en brouillon, sinon affiche une erreur et renvoie null.
    private function commandeModifiable(int $idCommande): ?array
    {
        $infos = (new Commande(Flight::db()))->trouver($idCommande);

        if ($infos === null) {
            Flight::response()->status(404);
            Flight::render('erreurs/404');
            return null;
        }
        if ($this->pasSaCommande($infos)) {
            return null;
        }
        if ($infos['statut'] !== 'draft') {
            Flight::response()->status(403);
            Flight::render('erreurs/403', ['message' => 'Cette commande n’est plus en brouillon : elle ne peut plus être modifiée.']);
            return null;
        }

        return $infos;
    }

    // Un utilisateur n'a accès qu'à ses propres commandes : sinon affiche 403 et renvoie true.
    private function pasSaCommande(array $infos): bool
    {
        $moi = $_SESSION['utilisateur'];
        if ($moi['role'] === 'utilisateur' && (int) $infos['id_utilisateur'] !== (int) $moi['id']) {
            Flight::response()->status(403);
            Flight::render('erreurs/403', ['message' => 'Cette commande ne vous appartient pas.']);
            return true;
        }

        return false;
    }

    private function verifierCsrf(): bool
    {
        if (!Csrf::verifier($_POST['_csrf'] ?? null)) {
            Flight::response()->status(403);
            Flight::render('erreurs/403', ['message' => 'Le formulaire a expiré. Rechargez la page.']);
            return false;
        }

        return true;
    }

    // $infos = null pour une nouvelle commande, sinon la commande à modifier.
    private function afficherFormulaire(array $erreurs = [], ?array $infos = null): void
    {
        $commande = new Commande(Flight::db());
        $message = $_SESSION['flash_commande'] ?? null;
        unset($_SESSION['flash_commande']);

        // Lignes à afficher [[produit, quantité], ...] :
        // celles envoyées (après une erreur), sinon celles de la commande, sinon une ligne vide.
        $lignes = [];
        if (isset($_POST['produits'])) {
            $quantites = array_values((array) ($_POST['quantites'] ?? []));
            foreach (array_values((array) $_POST['produits']) as $i => $idProduit) {
                $lignes[] = [$idProduit, $quantites[$i] ?? 1];
            }
        } elseif ($infos) {
            foreach ($commande->lignes((int) $infos['id_commande']) as $idProduit => $quantite) {
                $lignes[] = [$idProduit, $quantite];
            }
        }
        if ($lignes === []) {
            $lignes[] = ['', 1];
        }

        Flight::render('commande/nouvelle', [
            'infos' => $infos,
            'clients' => $commande->clients(),
            'produits' => $commande->produits(),
            'lignes' => $lignes,
            'erreurs' => $erreurs,
            'message' => $message,
            'jetonCsrf' => Csrf::token(),
        ]);
    }
}

<?php

class ProductController
{
    private const PRODUITS_PAR_PAGE = 10;

    /**
     * Liste des produits.
     */
    public function index(): void
    {
        if (!$this->autoriserConsultation()) {
            return;
        }

        $produitModel = $this->creerModele();

        $texte = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
        $filtres = $texte === '' ? [] : ['q' => $texte];
        $categorie = filter_var($_GET['categorie'] ?? '', FILTER_VALIDATE_INT);
        if ($categorie > 0) {
            $filtres['categorie'] = $categorie;
        }
        // Lien de l'alerte de stock bas du tableau de bord : /produits?stock_max=10
        $stockMax = filter_var($_GET['stock_max'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
        if ($stockMax !== false) {
            $filtres['stock_max'] = $stockMax;
        }

        // Colonnes autorisées pour le tri.
        $trisAutorises = [
            'nom',
            'categorie',
            'prix',
            'stock',
            'disponibilite',
        ];

        // Récupération et validation du tri.
        $tri = isset($_GET['tri']) && is_string($_GET['tri'])
            ? $_GET['tri']
            : 'nom';

        if (!in_array($tri, $trisAutorises, true)) {
            $tri = 'nom';
        }

        // Récupération et validation de l'ordre.
        $ordre = isset($_GET['ordre']) && is_string($_GET['ordre'])
            ? strtolower($_GET['ordre'])
            : 'asc';

        if (!in_array($ordre, ['asc', 'desc'], true)) {
            $ordre = 'asc';
        }

        // Pagination.
        $nombreProduits = $produitModel->compter($filtres);
        $nombrePages = max(
            1,
            (int) ceil($nombreProduits / self::PRODUITS_PAR_PAGE)
        );

        $page = isset($_GET['page']) && is_numeric($_GET['page'])
            ? (int) $_GET['page']
            : 1;

        $page = max(1, min($page, $nombrePages));

        $decalage = ($page - 1) * self::PRODUITS_PAR_PAGE;

        // Récupération des produits avec le tri choisi.
        $produits = $produitModel->lister(
            self::PRODUITS_PAR_PAGE,
            $decalage,
            $tri,
            $ordre,
            $filtres
        );

        $premierResultat = $nombreProduits > 0
            ? $decalage + 1
            : 0;

        $dernierResultat = min(
            $decalage + self::PRODUITS_PAR_PAGE,
            $nombreProduits
        );

        Flight::render('product/index', [
            'produits' => $produits,
            'categories' => $this->creerCategories()->lister(),
            'page' => $page,
            'nombrePages' => $nombrePages,
            'nombreProduits' => $nombreProduits,
            'premierResultat' => $premierResultat,
            'dernierResultat' => $dernierResultat,
            'flash' => $_SESSION['flash'] ?? null,
            'peutModifier' => $this->peutModifier(),
            'filtres' => $filtres,
            'triActuel' => $tri,
            'ordreActuel' => $ordre,
        ]);
    }

    /**
     * Affiche le détail d'un produit.
     */
    public function show(string $id): void
    {
        if (!$this->autoriserConsultation()) {
            return;
        }

        $idProduit = $this->idValide($id);

        if ($idProduit === null) {
            $this->afficherIntrouvable();
            return;
        }

        $produit = $this->creerModele()->trouverParId($idProduit);

        if ($produit === null) {
            $this->afficherIntrouvable();
            return;
        }

        Flight::render('product/show', [
            'produit' => $produit,
            'flash' => $this->lireFlash(),
            'peutModifier' => $this->peutModifier(),
        ]);
    }

    /**
     * Affiche le formulaire de création.
     */
    public function nouveau(): void
    {
        if (!$this->autoriserModification()) {
            return;
        }

        $this->afficherFormulaire('creation', [
            'nom' => '',
            'description' => '',
            'prix' => '',
            'stock' => '',
            'id_categorie' => '',
            'disponible' => 1,
        ]);
    }

    /**
     * Enregistre un nouveau produit.
     */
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

        $produitModel = $this->creerModele();
        $erreurs = $this->valider($donnees);

        if ($erreurs === []) {
            if (!$this->creerCategories()->existe(
                $donnees['id_categorie']
            )) {
                $erreurs['id_categorie'] = 'Sélectionnez une catégorie valide.';
            }
        }

        if (
            $erreurs === []
            && $produitModel->existeDeja(
                $donnees['id_categorie'],
                $donnees['nom']
            )
        ) {
            $erreurs['nom'] = 'Ce nom est déjà utilisé dans cette catégorie, y compris parmi les produits archivés.';
        }

        if ($erreurs !== []) {
            Flight::response()->status(422);
            $this->afficherFormulaire('creation', $donnees, $erreurs);
            return;
        }

        $idProduit = $produitModel->creer($donnees);
        EnvoiUnique::memoriser('/produits/' . $idProduit);

        $this->definirFlash('Le produit a été créé.');

        Flight::redirect('/produits/' . $idProduit);
    }

    /**
     * Affiche le formulaire de modification.
     */
    public function modifierFormulaire(string $id): void
    {
        if (!$this->autoriserModification()) {
            return;
        }

        $idProduit = $this->idValide($id);

        $produit = $idProduit === null
            ? null
            : $this->creerModele()->trouverParId($idProduit);

        if ($produit === null) {
            $this->afficherIntrouvable();
            return;
        }

        $this->afficherFormulaire(
            'modification',
            $produit,
            [],
            $idProduit
        );
    }

    /**
     * Enregistre les modifications.
     */
    public function modifier(string $id): void
    {
        if (!$this->autoriserModification()) {
            return;
        }

        if (!$this->verifierJetonCsrf()) {
            return;
        }

        $idProduit = $this->idValide($id);

        $produitModel = $this->creerModele();

        $produit = $idProduit === null
            ? null
            : $produitModel->trouverParId($idProduit);

        if ($produit === null) {
            $this->afficherIntrouvable();
            return;
        }

        $donnees = $this->donneesSoumises();

        $erreurs = $this->valider($donnees);

        if ($erreurs === []) {
            if (!$this->creerCategories()->existe(
                $donnees['id_categorie']
            )) {
                $erreurs['id_categorie'] = 'Sélectionnez une catégorie valide.';
            }
        }

        if (
            $erreurs === []
            && $produitModel->existeDeja(
                $donnees['id_categorie'],
                $donnees['nom'],
                $idProduit
            )
        ) {
            $erreurs['nom'] = 'Ce nom est déjà utilisé dans cette catégorie, y compris parmi les produits archivés.';
        }

        if ($erreurs !== []) {
            Flight::response()->status(422);

            $this->afficherFormulaire(
                'modification',
                $donnees,
                $erreurs,
                $idProduit
            );

            return;
        }

        if (!$produitModel->modifier($idProduit, $donnees)) {
            $this->afficherIntrouvable();
            return;
        }

        $this->definirFlash('Les modifications du produit ont été enregistrées.');

        Flight::redirect('/produits/' . $idProduit);
    }

    /**
     * Affiche un formulaire.
     */
    private function afficherFormulaire(
        string $mode,
        array $produit,
        array $erreurs = [],
        ?int $idProduit = null
    ): void {
        Flight::render('product/form', [
            'mode' => $mode,
            'produit' => $produit,
            'erreurs' => $erreurs,
            'idProduit' => $idProduit,
            'categories' => $this->creerCategories()->lister(),
            'jetonCsrf' => $this->jetonCsrf(),
        ]);
    }

    /**
     * Récupère les données envoyées par le formulaire.
     */
    private function donneesSoumises(): array
    {
        $prix = trim((string) ($_POST['prix'] ?? ''));
        $stock = trim((string) ($_POST['stock'] ?? ''));
        $idCategorie = trim((string) ($_POST['id_categorie'] ?? ''));

        return [
            'nom' => trim((string) ($_POST['nom'] ?? '')),
            'description' => trim((string) ($_POST['description'] ?? '')),
            'prix' => $prix,
            'stock' => $stock,
            'id_categorie' => $idCategorie,
            'disponible' => (string) ($_POST['disponible'] ?? '1') === '1' ? 1 : 0,
        ];
    }

    /**
     * Validation des données.
     */
    private function valider(array $donnees): array
    {
        $erreurs = [];

        if ($donnees['nom'] === '') {
            $erreurs['nom'] = 'Le nom du produit est obligatoire.';
        } elseif (strlen($donnees['nom']) > 150) {
            $erreurs['nom'] = 'Le nom ne doit pas dépasser 150 caractères.';
        }

        if (strlen($donnees['description']) > 1000) {
            $erreurs['description'] = 'La description ne doit pas dépasser 1000 caractères.';
        }

        if (
            $donnees['prix'] === ''
            || filter_var($donnees['prix'], FILTER_VALIDATE_INT) === false
            || (int) $donnees['prix'] < 0
        ) {
            $erreurs['prix'] = 'Le prix doit être un entier positif ou nul.';
        }

        if (
            $donnees['stock'] === ''
            || filter_var($donnees['stock'], FILTER_VALIDATE_INT) === false
            || (int) $donnees['stock'] < 0
        ) {
            $erreurs['stock'] = 'Le stock doit être un entier positif ou nul.';
        }

        if (
            $donnees['id_categorie'] === ''
            || filter_var(
                $donnees['id_categorie'],
                FILTER_VALIDATE_INT
            ) === false
            || (int) $donnees['id_categorie'] < 1
        ) {
            $erreurs['id_categorie'] = 'Sélectionnez une catégorie.';
        }

        return $erreurs;
    }

    /**
     * Vérification du jeton CSRF.
     */
    private function verifierJetonCsrf(): bool
    {
        if (!Csrf::verifier($_POST['_csrf'] ?? null)) {
            Flight::response()->status(403);
            Flight::render('erreurs/403');
            return false;
        }

        return true;
    }

    private function jetonCsrf(): string
    {
        return Csrf::token();
    }

    /**
     * Messages temporaires.
     */
    private function definirFlash(string $message): void
    {
        $_SESSION['flash_produit'] = $message;
    }

    private function lireFlash(): ?string
    {
        $message = $_SESSION['flash_produit'] ?? null;

        unset($_SESSION['flash_produit']);

        return is_string($message) ? $message : null;
    }

    private function creerModele(): Product
    {
        return new Product(Flight::db());
    }

    private function creerCategories(): Category
    {
        return new Category(Flight::db());
    }

    /**
     * Vérifie l'identifiant transmis par l'URL.
     */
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
        Flight::render('erreurs/404');
    }

    /**
     * Consultation : tous les utilisateurs connectés.
     */
    private function autoriserConsultation(): bool
    {
        return Autorisation::roles([
            'utilisateur',
            'gestionnaire',
            'administrateur'
        ]);
    }

    /**
     * Modification : gestionnaire et administrateur seulement.
     */
    private function autoriserModification(): bool
    {
        return Autorisation::roles([
            'gestionnaire',
            'administrateur'
        ]);
    }

    private function peutModifier(): bool
    {
        $role = $_SESSION['utilisateur']['role'] ?? null;

        return in_array(
            $role,
            ['gestionnaire', 'administrateur'],
            true
        );
    }
}

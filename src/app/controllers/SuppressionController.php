<?php

final class SuppressionController
{
    private const ROLES = ['gestionnaire', 'administrateur'];
    private const TITRES = [
        'clients' => 'Clients', 'produits' => 'Produits',
        'categories' => 'Catégories', 'ingredients' => 'Ingrédients',
    ];

    public function index(): void
    {
        if (!Autorisation::roles(self::ROLES)) {
            return;
        }
        $modele = new Suppression(Flight::db());
        $groupes = [];
        foreach (self::TITRES as $type => $titre) {
            if (in_array($type, ['categories', 'ingredients'], true)) {
                $groupes[] = [$type, $titre, false, $modele->lister($type, false)];
            }
        }
        if ($_SESSION['utilisateur']['role'] === 'administrateur') {
            foreach (self::TITRES as $type => $titre) {
                $groupes[] = [$type, $titre, true, $modele->lister($type, true)];
            }
        }
        $message = $_SESSION['flash_suppression'] ?? null;
        unset($_SESSION['flash_suppression']);
        Flight::render('suppression/index', compact('groupes', 'message'));
    }

    // Corbeille : tous les éléments archivés (supprime_le rempli), par type.
    public function corbeille(): void
    {
        if (!Autorisation::roles(self::ROLES)) {
            return;
        }
        $modele = new Suppression(Flight::db());
        $groupes = [];
        foreach (self::TITRES as $type => $titre) {
            $groupes[] = [$type, $titre, $modele->lister($type, true)];
        }
        $message = $_SESSION['flash_corbeille'] ?? null;
        unset($_SESSION['flash_corbeille']);
        Flight::render('suppression/corbeille', compact('groupes', 'message'));
    }

    // Restaurer un élément de la corbeille (POST + jeton CSRF).
    public function restaurer(string $type, string $id): void
    {
        if (!Autorisation::roles(self::ROLES)) {
            return;
        }
        if (!Csrf::verifier($_POST['_csrf'] ?? null)) {
            Flight::response()->status(403);
            Flight::render('erreurs/403');
            return;
        }
        $modele = new Suppression(Flight::db());
        if (!isset(self::TITRES[$type]) || !($element = $modele->trouver($type, (int) $id, true))) {
            Flight::notFound();
            return;
        }
        try {
            $modele->restaurer($type, (int) $id);
            Journal::noter('restauration', $type, (int) $id, $element['nom']);
            $message = $element['nom'] . ' a été restauré.';
        } catch (DomainException $erreur) {
            $message = 'Restauration impossible. ' . $erreur->getMessage();
        }
        $_SESSION['flash_corbeille'] = $message;
        Flight::redirect('/corbeille');
    }

    public function traiter(string $type, string $id, string $action): void
    {
        $definitif = $action === 'effacer';
        if (!Autorisation::roles($definitif ? ['administrateur'] : self::ROLES)) {
            return;
        }
        $modele = new Suppression(Flight::db());
        if (!isset(self::TITRES[$type]) || !in_array($action, ['archiver', 'effacer'], true)
            || (!$definitif && $type === 'clients')
            || !filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
            || !($element = $modele->trouver($type, (int) $id, $definitif))) {
            Flight::notFound();
            return;
        }
        $produit = !$definitif && $type === 'produits';
        $retour = $produit ? '/produits' : ($definitif ? '/corbeille' : '/suppressions');
        if (Flight::request()->method !== 'POST') {
            $titre = self::TITRES[$type];
            Flight::render('suppression/confirmer', compact('titre', 'element', 'definitif', 'retour', 'type', 'id', 'action'));
            return;
        }
        $jeton = $_POST['_csrf'] ?? null;
        if (!is_string($jeton) || !Csrf::verifier($jeton)) {
            Flight::response()->status(403);
            Flight::render('erreurs/403');
            return;
        }
        try {
            $modele->supprimer($type, (int) $id, $definitif);
            Journal::noter($definitif ? 'suppression_definitive' : 'suppression_logique', $type, (int) $id, $element['nom']);
            $message = $element['nom'] . ($definitif ? ' a été effacé définitivement.' : ' a été retiré des listes actives.');
        } catch (DomainException $erreur) {
            $message = 'Suppression impossible. ' . $erreur->getMessage();
        }
        $_SESSION[$produit ? 'flash_produit' : ($definitif ? 'flash_corbeille' : 'flash_suppression')] = $message;
        Flight::redirect($retour);
    }
}

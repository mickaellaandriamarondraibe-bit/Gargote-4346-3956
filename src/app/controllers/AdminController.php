<?php

// Écrans réservés à l'administrateur : comptes (changement de rôle) et journal.
class AdminController
{
    public function utilisateurs(): void
    {
        if (!Autorisation::roles(['administrateur'])) {
            return;
        }
        $admin = new Administration(Flight::db());
        $message = $_SESSION['flash_admin'] ?? null;
        unset($_SESSION['flash_admin']);
        Flight::render('admin/utilisateurs', [
            'utilisateurs' => $admin->utilisateurs(),
            'roles' => $admin->roles(),
            'message' => $message,
        ]);
    }

    public function changerRole(string $id): void
    {
        if (!Autorisation::roles(['administrateur'])) {
            return;
        }
        if (!Csrf::verifier($_POST['_csrf'] ?? null)) {
            Flight::response()->status(403);
            Flight::render('erreurs/403');
            return;
        }

        $admin = new Administration(Flight::db());
        $utilisateur = $admin->utilisateur((int) $id);
        $nouveauRole = null;
        foreach ($admin->roles() as $role) {
            if ($role['id_role'] === (int) ($_POST['id_role'] ?? 0)) {
                $nouveauRole = $role;
            }
        }

        if (!$utilisateur || !$nouveauRole) {
            $message = 'Compte ou rôle introuvable.';
        } elseif ($utilisateur['id_utilisateur'] === $_SESSION['utilisateur']['id']) {
            $message = 'Vous ne pouvez pas changer votre propre rôle.';
        } elseif ($utilisateur['id_role'] === $nouveauRole['id_role']) {
            $message = 'Ce compte a déjà ce rôle.';
        } else {
            $admin->changerRole($utilisateur['id_utilisateur'], $nouveauRole['id_role']);
            Journal::noter('changement_role', 'User', $utilisateur['id_utilisateur'],
                $utilisateur['nom_complet'] . ' : ' . $utilisateur['role'] . ' → ' . $nouveauRole['nom']);
            $message = 'Le rôle de ' . $utilisateur['nom_complet'] . ' a été changé.';
        }

        $_SESSION['flash_admin'] = $message;
        Flight::redirect('/admin/utilisateurs');
    }

    public function journal(): void
    {
        if (!Autorisation::roles(['administrateur'])) {
            return;
        }

        // Filtres lus dans l'adresse, puis vérifiés.
        $date = (string) ($_GET['date'] ?? '');
        $filtres = [
            'action' => trim((string) ($_GET['action'] ?? '')),
            'utilisateur' => (int) ($_GET['utilisateur'] ?? 0),
            'date' => preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) ? $date : '',
        ];

        $parPage = 20;
        $total = Journal::compter($filtres);
        $pages = max(1, (int) ceil($total / $parPage));
        $page = min($pages, max(1, (int) ($_GET['page'] ?? 1)));

        Flight::render('admin/journal', [
            'lignes' => Journal::lister($filtres, $page, $parPage),
            'filtres' => $filtres,
            'actions' => Journal::actions(),
            'utilisateurs' => (new Administration(Flight::db()))->utilisateurs(),
            'total' => $total,
            'page' => $page,
            'pages' => $pages,
        ]);
    }
}

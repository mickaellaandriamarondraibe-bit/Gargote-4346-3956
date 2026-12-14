<?php

require_once __DIR__ . '/../repositories/TableauDeBord.php';
require_once __DIR__ . '/../controllers/TableauDeBordController.php';

// Notifications affichées sous le menu, sur toutes les pages (niveau 3, partie 2, étape 3).
// Elles reprennent les alertes du tableau de bord, avec les mêmes seuils et les mêmes requêtes.
// Rien n'est calculé si l'utilisateur a désactivé les notifications dans ses préférences.
class Notifications
{
    // Liste de [icône, texte, lien] pour l'utilisateur connecté ; vide si aucune.
    public static function pourUtilisateurCourant(): array
    {
        $utilisateur = $_SESSION['utilisateur'] ?? null;
        if (!$utilisateur || !Langue::preferences()['notifications']) {
            return [];
        }

        try {
            return self::calculer($utilisateur);
        } catch (PDOException) {
            return []; // base indisponible : la page s'affiche sans notification
        }
    }

    private static function calculer(array $utilisateur): array
    {
        $tableau = new TableauDeBord(Flight::db());
        $seuil = TableauDeBordController::SEUIL_STOCK_BAS;
        $heures = TableauDeBordController::DELAI_RETARD_HEURES;
        $gestion = in_array($utilisateur['role'], ['gestionnaire', 'administrateur'], true);
        $notifications = [];

        // Le stock ne concerne que la gestion ; un utilisateur ne voit que ses propres commandes en retard.
        if ($gestion) {
            $stockBas = count($tableau->stockBas($seuil));
            if ($stockBas > 0) {
                $notifications[] = ['⚠', Langue::texte('notif.stock_bas', ['nombre' => $stockBas, 'seuil' => $seuil]), '/produits?stock_max=' . $seuil];
            }
        }

        $retard = count($tableau->commandesEnRetard($heures, $gestion ? null : (int) $utilisateur['id']));
        if ($retard > 0) {
            $notifications[] = ['⏱', Langue::texte('notif.retard', ['nombre' => $retard, 'heures' => $heures]), '/commandes?retard=' . $heures];
        }

        return $notifications;
    }
}

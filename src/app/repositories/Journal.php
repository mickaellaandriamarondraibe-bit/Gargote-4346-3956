<?php

// Journal des actions sensibles (table AuditLog).
class Journal
{
    // Ajoute une ligne. L'auteur est l'utilisateur connecté (null si personne).
    public static function noter(string $action, string $type, ?int $idEntite, string $details = ''): void
    {
        Flight::db()->prepare(
            'INSERT INTO "AuditLog" (id_utilisateur, action, type_entite, id_entite, details, date_action)
             VALUES (?, ?, ?, ?, ?, datetime(\'now\', \'localtime\'))'
        )->execute([$_SESSION['utilisateur']['id'] ?? null, $action, $type, $idEntite, $details]);
    }
}

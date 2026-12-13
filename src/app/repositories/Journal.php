<?php

// Journal des actions sensibles (table AuditLog).
// Règle : ne jamais y écrire de mot de passe ni de jeton.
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

    // Partie WHERE commune à la liste et au comptage.
    private static function conditions(array $filtres): array
    {
        $sql = ' WHERE 1 = 1';
        $valeurs = [];
        if ($filtres['action'] !== '') {
            $sql .= ' AND j.action = ?';
            $valeurs[] = $filtres['action'];
        }
        if ($filtres['utilisateur'] > 0) {
            $sql .= ' AND j.id_utilisateur = ?';
            $valeurs[] = $filtres['utilisateur'];
        }
        if ($filtres['date'] !== '') {
            $sql .= ' AND date(j.date_action) = ?';
            $valeurs[] = $filtres['date'];
        }
        return [$sql, $valeurs];
    }

    public static function compter(array $filtres): int
    {
        [$where, $valeurs] = self::conditions($filtres);
        $requete = Flight::db()->prepare('SELECT COUNT(*) FROM "AuditLog" j' . $where);
        $requete->execute($valeurs);
        return (int) $requete->fetchColumn();
    }

    public static function lister(array $filtres, int $page, int $parPage): array
    {
        [$where, $valeurs] = self::conditions($filtres);
        $requete = Flight::db()->prepare(
            'SELECT j.*, u.nom_complet AS auteur
             FROM "AuditLog" j LEFT JOIN "User" u ON u.id_utilisateur = j.id_utilisateur'
            . $where . ' ORDER BY j.date_action DESC, j.id_journal DESC LIMIT ? OFFSET ?'
        );
        $valeurs[] = $parPage;
        $valeurs[] = ($page - 1) * $parPage;
        $requete->execute($valeurs);
        return $requete->fetchAll();
    }

    // Liste des actions déjà présentes, pour le filtre.
    public static function actions(): array
    {
        return Flight::db()->query('SELECT DISTINCT action FROM "AuditLog" ORDER BY action')->fetchAll(PDO::FETCH_COLUMN);
    }
}

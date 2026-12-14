<?php

// Préférences d'un utilisateur, enregistrées côté serveur dans la table UserPreference.
class Preference
{
    // Valeurs utilisées tant que l'utilisateur n'a rien enregistré.
    public const PAR_DEFAUT = ['langue' => 'fr', 'notifications' => true];

    public function __construct(private PDO $db)
    {
    }

    public function lire(int $idUtilisateur): array
    {
        $requete = $this->db->prepare(
            'SELECT langue, notifications FROM "UserPreference" WHERE id_utilisateur = ?'
        );
        $requete->execute([$idUtilisateur]);
        $ligne = $requete->fetch();

        if (!$ligne) {
            return self::PAR_DEFAUT;
        }

        return ['langue' => $ligne['langue'], 'notifications' => (bool) $ligne['notifications']];
    }

    // Crée la ligne la première fois, puis la met à jour : jamais deux lignes pour un même utilisateur.
    public function enregistrer(int $idUtilisateur, string $langue, bool $notifications): void
    {
        $this->db->prepare(
            'INSERT INTO "UserPreference" (id_utilisateur, langue, notifications, modifie_le)
             VALUES (?, ?, ?, CURRENT_TIMESTAMP)
             ON CONFLICT (id_utilisateur) DO UPDATE SET
                langue = excluded.langue,
                notifications = excluded.notifications,
                modifie_le = CURRENT_TIMESTAMP'
        )->execute([$idUtilisateur, $langue, $notifications ? 1 : 0]);
    }
}

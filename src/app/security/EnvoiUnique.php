<?php

// Évite les doublons quand un formulaire de création est renvoyé
// (bouton « Réessayer » après une coupure réseau, double clic...).
// Chaque formulaire affiché reçoit un jeton unique ; le serveur retient
// les jetons déjà traités et l'adresse de l'élément créé.
class EnvoiUnique
{
    // Champ caché à mettre dans le formulaire.
    public static function champ(): string
    {
        return '<input type="hidden" name="_envoi" value="' . bin2hex(random_bytes(16)) . '">';
    }

    // Adresse de l'élément déjà créé avec ce jeton, ou null si c'est un nouvel envoi.
    public static function dejaTraite(): ?string
    {
        $jeton = $_POST['_envoi'] ?? '';
        return is_string($jeton) ? ($_SESSION['envois'][$jeton] ?? null) : null;
    }

    // À appeler juste après la création : retient le jeton et l'adresse du résultat.
    public static function memoriser(string $adresse): void
    {
        $jeton = $_POST['_envoi'] ?? '';
        if (is_string($jeton) && $jeton !== '') {
            $_SESSION['envois'][$jeton] = $adresse;
            // On ne garde que les 20 derniers envois.
            $_SESSION['envois'] = array_slice($_SESSION['envois'], -20, null, true);
        }
    }
}

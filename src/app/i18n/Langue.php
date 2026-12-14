<?php

// Langue de l'interface (niveau 3, partie 2, étape 3).
// Les textes sont rangés dans un fichier par langue : app/lang/fr.php et app/lang/en.php.
class Langue
{
    // Langues proposées : code => nom affiché dans la liste.
    public const LANGUES = ['fr' => 'Français', 'en' => 'English'];

    private static ?array $preferences = null;
    private static array $textes = [];

    // Préférences de l'utilisateur connecté, relues dans la base une fois par page :
    // un choix fait depuis un autre navigateur s'applique sans reconnexion.
    public static function preferences(): array
    {
        if (self::$preferences === null) {
            $id = $_SESSION['utilisateur']['id'] ?? null;
            try {
                self::$preferences = $id === null
                    ? Preference::PAR_DEFAUT
                    : (new Preference(Flight::db()))->lire((int) $id);
            } catch (PDOException) {
                // Base indisponible (par exemple sur la page d'erreur 500) : valeurs par défaut.
                self::$preferences = Preference::PAR_DEFAUT;
            }
        }

        return self::$preferences;
    }

    // À appeler après un enregistrement, pour que la page suivante relise la base.
    public static function oublier(): void
    {
        self::$preferences = null;
    }

    public static function courante(): string
    {
        $langue = self::preferences()['langue'];

        return isset(self::LANGUES[$langue]) ? $langue : 'fr';
    }

    // Texte traduit. Une clé absente en anglais retombe sur le français, puis sur la clé elle-même.
    // Les :noms sont remplacés par les valeurs données, par exemple t('alerte.stock', ['nombre' => 3]).
    public static function texte(string $cle, array $valeurs = []): string
    {
        $texte = self::fichier(self::courante())[$cle] ?? self::fichier('fr')[$cle] ?? $cle;

        foreach ($valeurs as $nom => $valeur) {
            $texte = str_replace(':' . $nom, (string) $valeur, $texte);
        }

        return $texte;
    }

    private static function fichier(string $langue): array
    {
        return self::$textes[$langue] ??= require __DIR__ . '/../lang/' . $langue . '.php';
    }
}

// Raccourci pour les vues, texte déjà échappé pour le HTML : t('menu.clients').
function t(string $cle, array $valeurs = []): string
{
    return htmlspecialchars(Langue::texte($cle, $valeurs), ENT_QUOTES, 'UTF-8');
}

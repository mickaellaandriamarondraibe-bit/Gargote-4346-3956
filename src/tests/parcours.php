<?php

// Tests des parcours critiques à travers HTTP (niveau 3, partie 2, étape 5).
// Lance le serveur PHP intégré sur une base temporaire recréée avec schema.sql et seed.sql :
// la base de travail (database/data.sqlite) n'est jamais modifiée.
// Lancement : composer test:parcours

declare(strict_types=1);

$racine = dirname(__DIR__);
$port = 8765;
$adresse = "http://127.0.0.1:$port";
$dossier = sys_get_temp_dir() . '/gargote-parcours-' . getmypid();
mkdir($dossier, 0700, true);
$base = "$dossier/data.sqlite";

$pdo = new PDO('sqlite:' . $base, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$pdo->exec((string) file_get_contents("$racine/database/schema.sql"));
$pdo->exec((string) file_get_contents("$racine/database/seed.sql"));
$pdo = null;

$serveur = proc_open(
    [PHP_BINARY, '-S', "127.0.0.1:$port", '-t', "$racine/public", "$racine/public/router.php"],
    [1 => ['file', "$dossier/serveur.log", 'w'], 2 => ['file', "$dossier/serveur.log", 'a']],
    $tuyaux,
    $racine,
    getenv() + ['GARGOTE_DB' => $base]
);

$echecs = [];
$nombre = 0;

// Une requête ; le fichier de cookies joue le rôle d'un navigateur.
function requete(string $navigateur, string $methode, string $chemin, array $donnees = []): array
{
    global $adresse, $dossier;
    $curl = curl_init($adresse . $chemin);
    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_COOKIEFILE => "$dossier/$navigateur.cookies",
        CURLOPT_COOKIEJAR => "$dossier/$navigateur.cookies",
        CURLOPT_CUSTOMREQUEST => $methode,
    ]);
    if ($methode === 'POST') {
        curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($donnees));
    }
    $corps = (string) curl_exec($curl);
    $code = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
    $redirection = (string) curl_getinfo($curl, CURLINFO_REDIRECT_URL);
    curl_close($curl);

    return [$code, str_replace($adresse, '', $redirection), $corps];
}

function jeton(string $navigateur, string $chemin): string
{
    [, , $corps] = requete($navigateur, 'GET', $chemin);
    preg_match('/name="_csrf"\s+value="([^"]+)"/', $corps, $trouve);

    return $trouve[1] ?? '';
}

function connecter(string $navigateur, string $email, string $motDePasse = 'Gargote123!'): void
{
    requete($navigateur, 'POST', '/connexion', [
        '_csrf' => jeton($navigateur, '/connexion'),
        'email' => $email,
        'mot_de_passe' => $motDePasse,
    ]);
}

function attendre(string $description, bool $condition): void
{
    global $echecs, $nombre;
    $nombre++;
    if (!$condition) {
        $echecs[] = $description;
    }
}

try {
    // Attendre que le serveur réponde.
    for ($i = 0; $i < 50 && @file_get_contents("$adresse/") === false; $i++) {
        usleep(100000);
    }

    connecter('utilisateur', 'utilisateur@gargote.mg');
    connecter('gestionnaire', 'gestionnaire@gargote.mg');
    connecter('admin', 'admin@gargote.mg');

    // 1. Droits de chaque écran : code attendu pour visiteur, utilisateur, gestionnaire, administrateur.
    // 303 = renvoi vers /connexion pour un visiteur.
    $droits = [
        '/' => [200, 200, 200, 200],
        '/clients' => [303, 200, 200, 200],
        '/clients/1' => [303, 200, 200, 200],
        '/clients/nouveau' => [303, 200, 200, 200],
        '/clients/1/supprimer' => [303, 403, 200, 200],
        '/commandes' => [303, 200, 200, 200],
        '/commandes/nouvelle' => [303, 200, 200, 403],
        '/commandes/1' => [303, 200, 200, 200],
        '/commandes/3' => [303, 403, 200, 200], // commande du gestionnaire : refusée à l'utilisateur
        '/commandes/3/modifier' => [303, 403, 200, 403],
        '/produits' => [303, 200, 200, 200],
        '/produits/nouveau' => [303, 403, 200, 200],
        '/produits/1/modifier' => [303, 403, 200, 200],
        '/tableau-de-bord' => [303, 403, 200, 200],
        '/corbeille' => [303, 403, 200, 200],
        '/suppressions' => [303, 403, 200, 200],
        // Effacement définitif : réservé à l'administrateur ; le produit 1 n'est pas archivé, donc introuvable (404).
        '/suppressions/produits/1/effacer' => [303, 403, 403, 404],
        '/admin/journal' => [303, 403, 403, 200],
        '/admin/utilisateurs' => [303, 403, 403, 200],
        '/profil' => [303, 200, 200, 200],
        '/clients/999' => [303, 404, 404, 404],
        '/page-inexistante' => [404, 404, 404, 404],
    ];
    $navigateurs = ['visiteur', 'utilisateur', 'gestionnaire', 'admin'];
    foreach ($droits as $chemin => $codes) {
        foreach ($navigateurs as $i => $navigateur) {
            [$code] = requete($navigateur, 'GET', $chemin);
            attendre("GET $chemin en $navigateur : $codes[$i] attendu, $code reçu", $code === $codes[$i]);
        }
    }

    // 2. Formulaires sans jeton CSRF : refusés même pour l'administrateur.
    foreach (['/clients/nouveau', '/commandes/3/statut', '/admin/utilisateurs/3/role', '/profil', '/profil/preferences', '/deconnexion'] as $chemin) {
        [$code] = requete('admin', 'POST', $chemin, ['x' => '1']);
        attendre("POST $chemin sans jeton : 403 attendu, $code reçu", $code === 403);
    }

    // 3. Actions interdites avec un jeton valide.
    $jetonUtilisateur = jeton('utilisateur', '/profil');
    [$code] = requete('utilisateur', 'POST', '/commandes/2/statut', ['_csrf' => $jetonUtilisateur, 'statut' => 'delivered']);
    attendre("Changement de statut par un utilisateur : 403 attendu, $code reçu", $code === 403);
    [$code] = requete('gestionnaire', 'POST', '/admin/utilisateurs/3/role', ['_csrf' => jeton('gestionnaire', '/profil'), 'role' => 'administrateur']);
    attendre("Changement de rôle par un gestionnaire : 403 attendu, $code reçu", $code === 403);
    requete('utilisateur', 'POST', '/profil', ['_csrf' => $jetonUtilisateur, 'nom_complet' => 'Tiana Mpiasa', 'email' => 'utilisateur@gargote.mg', 'role' => 'administrateur']);
    [, , $corps] = requete('utilisateur', 'GET', '/profil');
    attendre('Champ « rôle » envoyé dans le profil : ignoré', str_contains($corps, '<strong>utilisateur</strong>'));

    // 4. Mot de passe oublié : même message pour une adresse inconnue (aucun e-mail n'est écrit).
    [, , $corps] = requete('visiteur', 'POST', '/reset', ['_csrf' => jeton('visiteur', '/reset'), 'email' => 'inconnu@gargote.mg']);
    attendre('Réinitialisation pour une adresse inconnue : message neutre', str_contains($corps, 'Si cette adresse correspond à un compte actif'));
    [$code] = requete('visiteur', 'GET', '/reset/jeton-invente');
    attendre("Lien de réinitialisation inventé : 400 attendu, $code reçu", $code === 400);

    // 5. Préférences : retrouvées après déconnexion, depuis un autre navigateur.
    requete('utilisateur', 'POST', '/profil/preferences', ['_csrf' => jeton('utilisateur', '/profil'), 'langue' => 'en', 'notifications' => '1']);
    requete('utilisateur', 'POST', '/deconnexion', ['_csrf' => jeton('utilisateur', '/profil')]);
    connecter('autre-navigateur', 'utilisateur@gargote.mg');
    [, , $corps] = requete('autre-navigateur', 'GET', '/commandes');
    attendre('Langue retrouvée depuis un autre navigateur', str_contains($corps, '<html lang="en">') && str_contains($corps, '>Orders<'));
    [$code] = requete('autre-navigateur', 'POST', '/profil/preferences', ['_csrf' => jeton('autre-navigateur', '/profil'), 'langue' => 'de']);
    attendre("Langue hors liste : 422 attendu, $code reçu", $code === 422);
} finally {
    proc_terminate($serveur);
    proc_close($serveur);
    array_map('unlink', glob("$dossier/*"));
    rmdir($dossier);
}

if ($echecs !== []) {
    fwrite(STDERR, "Échecs (" . count($echecs) . " sur $nombre) :\n- " . implode("\n- ", $echecs) . "\n");
    exit(1);
}

echo "Parcours réussis : $nombre vérifications.\n";

<?php

declare(strict_types=1);

function verifier(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

try {
    ini_set('session.save_path', sys_get_temp_dir());

    $pdo = new PDO('sqlite::memory:', null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec((string) file_get_contents(__DIR__ . '/../database/schema.sql'));
    $pdo->exec((string) file_get_contents(__DIR__ . '/../database/seed.sql'));
    $pdo->exec('PRAGMA foreign_keys = ON');

    verifier($pdo->query('PRAGMA integrity_check')->fetchColumn() === 'ok', 'La base SQLite est invalide.');
    verifier($pdo->query('PRAGMA foreign_key_check')->fetchAll() === [], 'Une clé étrangère est invalide.');
    verifier((int) $pdo->query('SELECT COUNT(*) FROM "User"')->fetchColumn() === 3, 'Le seed doit créer trois utilisateurs.');
    verifier((int) $pdo->query('SELECT COUNT(*) FROM "Customer"')->fetchColumn() === 3, 'Le seed doit créer trois clients.');

    require_once __DIR__ . '/../app/repositories/Client.php';
    require_once __DIR__ . '/../app/repositories/Product.php';
    require_once __DIR__ . '/../app/repositories/Commande.php';

    $clients = new Client($pdo);
    verifier($clients->compter(['q' => '%']) === 0, 'La recherche doit traiter % comme un caractère.');
    $produits = new Product($pdo);
    $criteres = ['categorie' => 1, 'q' => 'VARY'];
    verifier($produits->compter($criteres) === 3, 'Nombre de produits filtrés incorrect.');
    $page = $produits->lister(1, 1, 'prix', 'asc', $criteres);
    verifier((int) $page[0]['prix'] === 7500, 'Le tri doit précéder la pagination.');

    $commandes = new Commande($pdo);
    $criteres = ['date' => '2026-12-08', 'statut' => 'validated', 'q' => 'Valid'];
    verifier($commandes->compter($criteres, 3) === 1, 'Filtres de commande incorrects.');
    verifier($commandes->lister(2, 10, 0, 'total', 'desc', $criteres) === [], 'Commande hors périmètre.');
    verifier($commandes->compter(['date' => '2026-12-09']) === 0, 'Filtre de date ignoré.');

    $hash = (string) $pdo->query('SELECT mot_de_passe_hache FROM "User" LIMIT 1')->fetchColumn();
    verifier(password_verify('Gargote123!', $hash), 'Le mot de passe de démonstration ne correspond pas au seed.');

    require_once __DIR__ . '/../app/security/Csrf.php';
    $token = Csrf::token();
    verifier(Csrf::verifier($token), 'Le jeton CSRF valide est refusé.');
    verifier(!Csrf::verifier('jeton-invalide'), 'Un jeton CSRF invalide est accepté.');

    require __DIR__ . '/suppressions.php';
    echo "Tests de cohérence réussis.\n";
} catch (Throwable $erreur) {
    fwrite(STDERR, "Échec : {$erreur->getMessage()}\n");
    exit(1);
}

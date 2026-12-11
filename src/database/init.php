<?php

declare(strict_types=1);

$database = __DIR__ . '/data.sqlite';
$forcer = in_array('--force', $argv, true);

if (is_file($database) && !$forcer) {
    fwrite(STDERR, "La base existe déjà. Relancez avec --force pour la recréer.\n");
    exit(1);
}

if (is_file($database) && !unlink($database)) {
    fwrite(STDERR, "Impossible de supprimer l’ancienne base.\n");
    exit(1);
}

try {
    $pdo = new PDO('sqlite:' . $database, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    $pdo->exec((string) file_get_contents(__DIR__ . '/schema.sql'));
    $pdo->exec((string) file_get_contents(__DIR__ . '/seed.sql'));
    $pdo->exec('PRAGMA foreign_keys = ON');

    $erreurs = $pdo->query('PRAGMA foreign_key_check')->fetchAll();
    if ($erreurs !== []) {
        throw new RuntimeException('La vérification des clés étrangères a échoué.');
    }

    echo "Base créée dans database/data.sqlite.\n";
} catch (Throwable $erreur) {
    if (is_file($database)) {
        unlink($database);
    }
    fwrite(STDERR, "Initialisation impossible : {$erreur->getMessage()}\n");
    exit(1);
}

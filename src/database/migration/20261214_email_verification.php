<?php
declare(strict_types=1);

$dbPath = __DIR__ . '/../data.sqlite';

if (!is_file($dbPath)) {
    exit("Base de données introuvable : $dbPath\n");
}

$db = new PDO('sqlite:' . $dbPath);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->exec('PRAGMA foreign_keys = ON');

$colonnes = $db->query('PRAGMA table_info("User")')->fetchAll(PDO::FETCH_ASSOC);

$colonneExiste = false;

foreach ($colonnes as $colonne) {
    if ($colonne['name'] === 'email_verifie_le') {
        $colonneExiste = true;
        break;
    }
}

if (!$colonneExiste) {
    $db->exec(
        'ALTER TABLE "User"
         ADD COLUMN email_verifie_le TEXT DEFAULT NULL'
    );

    // Les comptes déjà existants restent utilisables.
    $db->exec(
        'UPDATE "User"
         SET email_verifie_le = CURRENT_TIMESTAMP
         WHERE email_verifie_le IS NULL'
    );
}

$db->exec('
    CREATE TABLE IF NOT EXISTS "EmailVerificationToken" (
        id_token INTEGER PRIMARY KEY AUTOINCREMENT,
        id_utilisateur INTEGER NOT NULL,
        type TEXT NOT NULL
            CHECK (type IN ("inscription", "changement_email")),
        email_cible TEXT NOT NULL,
        token_hache TEXT NOT NULL UNIQUE,
        cree_le TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
        expire_le TEXT NOT NULL,
        utilise_le TEXT DEFAULT NULL,
        FOREIGN KEY (id_utilisateur)
            REFERENCES "User" (id_utilisateur)
            ON UPDATE CASCADE
            ON DELETE CASCADE
    )
');

$db->exec('
    CREATE INDEX IF NOT EXISTS idx_email_verification_user
    ON "EmailVerificationToken" (id_utilisateur, type)
');

$db->exec('
    CREATE INDEX IF NOT EXISTS idx_email_verification_expiration
    ON "EmailVerificationToken" (expire_le)
');

echo "Migration de vérification des e-mails terminée.\n";
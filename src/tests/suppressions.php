<?php

foreach (['Suppression', 'Client', 'Product', 'Category', 'Commande'] as $classe) {
    require_once __DIR__ . "/../app/repositories/$classe.php";
}

// Utiliser une base indépendante pour ne pas modifier les autres scénarios.
$dbTest = new PDO('sqlite::memory:', null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
foreach (['schema', 'seed'] as $script) {
    $dbTest->exec(file_get_contents(__DIR__ . "/../database/$script.sql"));
}
$dbTest->exec('PRAGMA foreign_keys = ON');
$suppressions = new Suppression($dbTest);
$refus = static function (string $type, int $id, bool $definitif) use ($suppressions, $dbTest): void {
    try {
        $suppressions->supprimer($type, $id, $definitif);
    } catch (DomainException $erreur) {
        verifier(!$dbTest->inTransaction(), 'Transaction encore ouverte après un blocage.');
        return;
    }
    throw new RuntimeException("Suppression inattendue de $type #$id.");
};

$clientsTest = new Client($dbTest);
$produitsTest = new Product($dbTest);
$commandesTest = new Commande($dbTest);
$refus('produits', 6, true);
$refus('produits', 3, false); // Brouillon
$refus('categories', 1, false);
$refus('ingredients', 1, false);
verifier($clientsTest->supprimer(1) && !$clientsTest->trouverParId(1), 'Client encore actif.');
$refus('clients', 1, true);
$suppressions->supprimer('produits', 1, false);
verifier(!$produitsTest->trouverParId(1), 'Produit archivé encore visible.');
verifier(!in_array(1, array_column($commandesTest->produits(), 'id_produit')), 'Produit archivé encore proposé.');
$refus('produits', 1, true);
verifier(count($commandesTest->lignesDetail(1)) === 2, 'Historique de commande modifié.');

$suppressions->supprimer('produits', 6, false);
$suppressions->supprimer('categories', 4, false);
verifier(!(new Category($dbTest))->existe(4), 'Catégorie archivée encore active.');
$refus('categories', 4, true);
$suppressions->supprimer('produits', 6, true);
$suppressions->supprimer('categories', 4, true);
verifier(!$suppressions->trouver('produits', 6, true), 'Produit encore archivé.');
$dbTest->exec("INSERT INTO Ingredient(nom) VALUES ('Ingrédient test')");
$idTest = (int) $dbTest->lastInsertId();
$suppressions->supprimer('ingredients', $idTest, false);
$suppressions->supprimer('ingredients', $idTest, true);
verifier($dbTest->query('PRAGMA foreign_key_check')->fetchAll() === [], 'Lien invalide après suppression.');

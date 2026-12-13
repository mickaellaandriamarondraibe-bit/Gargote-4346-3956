<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Confirmer la suppression - Gargote</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
<?php $sectionActive = 'produits'; require __DIR__ . '/../partials/header.php'; ?>
<main class="page-shell">
    <div class="breadcrumbs" aria-label="Fil d’Ariane">
        <a href="/produits">Produits</a> / <a href="/suppressions">Suppressions</a> / <span aria-current="page">Confirmation</span>
    </div>
    <section class="confirm-panel">
        <span class="confirm-icon" aria-hidden="true">!</span>
        <p class="eyebrow"><?= $titre ?> · N° <?= (int) $id ?></p>
        <h1><?= $definitif ? 'Effacer définitivement' : 'Supprimer' ?> « <?= htmlspecialchars($element['nom']) ?> » ?</h1>
        <p><?= $definitif ? 'Cette action est irréversible. Elle efface la fiche archivée de la base de données.'
            : 'La fiche sera archivée et retirée des listes actives.' ?></p>
        <?php if ($definitif && $type === 'produits'): ?>
            <p>La composition de ce produit sera également effacée. Les ingrédients seront conservés.</p>
        <?php endif; ?>
        <form class="confirm-actions" method="post" action="/suppressions/<?= $type ?>/<?= (int) $id ?>/<?= $action ?>">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">
            <a class="back-link" href="<?= $retour ?>">Annuler</a>
            <button class="delete-button" type="submit"><?= $definitif ? 'Effacer définitivement' : 'Confirmer la suppression' ?></button>
        </form>
    </section>
</main>
</body>
</html>

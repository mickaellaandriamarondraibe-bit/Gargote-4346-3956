<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion des suppressions - Gargote</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
<?php $sectionActive = 'produits'; require __DIR__ . '/../partials/header.php'; ?>
<main class="page-shell">
    <div class="breadcrumbs"><a href="/produits">Produits</a> / Suppressions</div>
    <h1>Gestion des suppressions</h1>
    <p class="subtitle">Pour retirer un client ou un produit, ouvrez sa fiche. Les commandes existantes restent consultables.</p>
    <?php if ($message): ?>
        <div class="flash-message" role="status"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <?php foreach ($groupes as [$type, $titre, $archive, $elements]): ?>
        <section class="panel">
            <div class="panel-heading">
                <h2><?= $archive ? 'Archives · ' : '' ?><?= $titre ?> (<?= count($elements) ?>)</h2>
            </div>
            <?php if (!$elements): ?>
                <p class="empty-state">Aucun élément<?= $archive ? ' archivé' : ' actif' ?>.</p>
            <?php else: ?>
                <div class="table-scroll">
                    <table>
                        <thead><tr><th>N°</th><th>Nom</th>
                            <?php if ($archive): ?><th>Archivage (UTC)</th><?php endif; ?>
                            <th>Action</th>
                        </tr></thead>
                        <tbody>
                        <?php foreach ($elements as $ligne): ?>
                            <tr>
                                <td><?= (int) $ligne['id'] ?></td>
                                <td><?= htmlspecialchars($ligne['nom']) ?></td>
                                <?php if ($archive): ?><td><?= htmlspecialchars($ligne['supprime_le']) ?></td><?php endif; ?>
                                <td><a class="text-action danger-action"
                                    href="/suppressions/<?= $type ?>/<?= (int) $ligne['id'] ?>/<?= $archive ? 'effacer' : 'archiver' ?>">
                                    <?= $archive ? 'Effacer définitivement' : 'Supprimer' ?>
                                </a></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    <?php endforeach; ?>
</main>
</body>
</html>

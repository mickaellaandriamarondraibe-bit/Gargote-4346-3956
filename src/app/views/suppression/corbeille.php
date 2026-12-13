<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Corbeille - Gargote</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
<?php $sectionActive = 'produits'; require __DIR__ . '/../partials/header.php'; ?>
<main class="page-shell">
    <div class="breadcrumbs" aria-label="Fil d’Ariane">
        <a href="/">Accueil</a> / <a href="/produits">Produits</a> / <span aria-current="page">Corbeille</span>
    </div>
    <section class="page-heading">
        <div>
            <p class="eyebrow">ESPACE DE GESTION</p>
            <h1>Corbeille</h1>
            <p class="subtitle">Éléments supprimés : ils n’apparaissent plus dans les listes, mais restent dans la base.</p>
        </div>
    </section>

    <?php if ($message): ?>
        <div class="flash-message" role="status"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php foreach ($groupes as [$type, $titre, $elements]): ?>
        <section class="panel">
            <div class="panel-heading">
                <h2><?= $titre ?> (<?= count($elements) ?>)</h2>
            </div>
            <?php if (!$elements): ?>
                <p class="empty-state">Aucun élément dans la corbeille.</p>
            <?php else: ?>
                <div class="table-scroll">
                    <table>
                        <thead><tr><th>N°</th><th>Nom</th><th>Supprimé le (UTC)</th><th>Actions</th></tr></thead>
                        <tbody>
                        <?php foreach ($elements as $ligne): ?>
                            <tr>
                                <td><?= (int) $ligne['id'] ?></td>
                                <td><?= htmlspecialchars($ligne['nom']) ?></td>
                                <td><?= htmlspecialchars($ligne['supprime_le']) ?></td>
                                <td class="corbeille-actions">
                                    <form method="post" action="/corbeille/<?= $type ?>/<?= (int) $ligne['id'] ?>/restaurer">
                                        <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">
                                        <button class="back-link" type="submit">Restaurer</button>
                                    </form>
                                    <?php if ($_SESSION['utilisateur']['role'] === 'administrateur'): ?>
                                        <a class="text-action danger-action" href="/suppressions/<?= $type ?>/<?= (int) $ligne['id'] ?>/effacer">Effacer définitivement</a>
                                    <?php endif; ?>
                                </td>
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

<?php
$lien = static fn(int $p): string => '?' . http_build_query($filtres + ['page' => $p]);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Journal des actions - Gargote</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
<?php $sectionActive = 'admin'; require __DIR__ . '/../partials/header.php'; ?>
<main class="page-shell">
    <div class="breadcrumbs" aria-label="Fil d’Ariane">
        <a href="/">Accueil</a> / <span aria-current="page">Journal des actions</span>
    </div>
    <section class="page-heading">
        <div>
            <p class="eyebrow">ADMINISTRATION</p>
            <h1>Journal des actions</h1>
            <p class="subtitle"><?= $total ?> action(s) enregistrée(s).</p>
        </div>
        <div class="heading-actions"><a class="back-link" href="/admin/utilisateurs">Comptes et rôles</a></div>
    </section>

    <section class="panel">
        <form class="liste-filtres" method="get">
            <label>Action
                <select name="action">
                    <option value="">Toutes</option>
                    <?php foreach ($actions as $a): ?>
                        <option <?= $filtres['action'] === $a ? 'selected' : '' ?>><?= htmlspecialchars($a) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Utilisateur
                <select name="utilisateur">
                    <option value="">Tous</option>
                    <?php foreach ($utilisateurs as $u): ?>
                        <option value="<?= (int) $u['id_utilisateur'] ?>" <?= $filtres['utilisateur'] === $u['id_utilisateur'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($u['nom_complet']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Date
                <input type="date" name="date" value="<?= htmlspecialchars($filtres['date']) ?>">
            </label>
            <button class="primary-link" type="submit">Appliquer</button>
            <a class="text-action" href="/admin/journal">Réinitialiser</a>
        </form>

        <?php if (!$lignes): ?>
            <div class="empty-state"><h3>Aucune action ne correspond à vos critères</h3></div>
        <?php else: ?>
            <div class="table-scroll">
                <table>
                    <thead><tr><th>Date</th><th>Utilisateur</th><th>Action</th><th>Élément</th><th>Détails</th></tr></thead>
                    <tbody>
                    <?php foreach ($lignes as $l): ?>
                        <tr>
                            <td><?= htmlspecialchars($l['date_action']) ?></td>
                            <td><?= htmlspecialchars($l['auteur'] ?? 'Visiteur') ?></td>
                            <td><?= htmlspecialchars($l['action']) ?></td>
                            <td><?= htmlspecialchars($l['type_entite']) ?><?= $l['id_entite'] ? ' n° ' . (int) $l['id_entite'] : '' ?></td>
                            <td><?= htmlspecialchars((string) $l['details']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <nav class="pagination" aria-label="Pages">
                <?php if ($page > 1): ?><a class="page-link" href="<?= htmlspecialchars($lien($page - 1)) ?>">← Précédent</a><?php endif; ?>
                <span>Page <?= $page ?> sur <?= $pages ?></span>
                <?php if ($page < $pages): ?><a class="page-link" href="<?= htmlspecialchars($lien($page + 1)) ?>">Suivant →</a><?php endif; ?>
            </nav>
        <?php endif; ?>
    </section>
</main>
</body>
</html>

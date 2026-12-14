<!DOCTYPE html>
<html lang="<?= Langue::courante() ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('commandes.titre') ?> - Gargote</title>
    <link rel="stylesheet" href="/css/app.css">
    <link rel="stylesheet" href="/css/commandes.css">
</head>
<body>
    <?php $sectionActive = 'commandes'; require __DIR__ . '/../partials/header.php'; ?>

    <main class="page-shell">
        <section class="page-heading">
            <div>
                <p class="eyebrow"><?= t('page.espace_gestion') ?></p>
                <h1><?= t('commandes.titre') ?></h1>
                <p class="subtitle"><?= t('commandes.sous_titre') ?></p>
            </div>
            <?php if ($peutCreer): ?>
                <div class="heading-actions">
                    <a class="primary-link" href="/commandes/nouvelle">+ Nouvelle commande</a>
                </div>
            <?php endif; ?>
        </section>

        <?php if ($message): ?>
            <div class="flash-message" role="status"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <section class="panel">
            <?php require __DIR__ . '/../partials/filtres.php'; ?>
            <?php if ($commandes === []): ?>
                <div class="empty-state">
                    <?php if ($filtres): ?>
                        <h3>Aucun résultat ne correspond à vos critères</h3>
                        <p>Modifiez votre recherche ou réinitialisez les filtres.</p>
                    <?php else: ?>
                    <h3>Aucune commande pour le moment</h3>
                    <p>Les commandes saisies apparaîtront ici.</p>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col"><a href="<?= htmlspecialchars($urlTri('numero')) ?>">N°<?= $indicateurTri('numero') ?></a></th>
                                <th scope="col"><a href="<?= htmlspecialchars($urlTri('date')) ?>">Date<?= $indicateurTri('date') ?></a></th>
                                <th scope="col"><a href="<?= htmlspecialchars($urlTri('client')) ?>">Client<?= $indicateurTri('client') ?></a></th>
                                <th scope="col"><a href="<?= htmlspecialchars($urlTri('statut')) ?>">Statut<?= $indicateurTri('statut') ?></a></th>
                                <th scope="col"><a href="<?= htmlspecialchars($urlTri('total')) ?>">Total<?= $indicateurTri('total') ?></a></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($commandes as $c): ?>
                                <tr>
                                    <td><a class="client-detail-link" href="/commandes/<?= $c['id_commande'] ?>">#<?= $c['id_commande'] ?></a></td>
                                    <td><?= date('d/m/Y H:i', strtotime($c['date_commande'])) ?></td>
                                    <td><span class="avatar" aria-hidden="true"><?= mb_strtoupper(mb_substr($c['client'], 0, 1)) ?></span><?= htmlspecialchars($c['client']) ?></td>
                                    <td><span class="statut statut-<?= $c['statut'] ?>"><?= htmlspecialchars($c['statut_libelle']) ?></span></td>
                                    <td><?= number_format($c['montant_total'], 0, ',', ' ') ?> Ar</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="pagination-bar">
                    <p class="results-summary"><?= (int) $total ?> commande<?= $total > 1 ? 's' : '' ?></p>
                    <?php if ($nombrePages > 1): ?>
                        <nav class="pagination" aria-label="Pagination des commandes">
                            <?php if ($page > 1): ?>
                                <a class="page-link" href="<?= htmlspecialchars($urlPage($page - 1)) ?>">← Précédent</a>
                            <?php endif; ?>
                            <span>Page <?= $page ?> sur <?= $nombrePages ?></span>
                            <?php if ($page < $nombrePages): ?>
                                <a class="page-link" href="<?= htmlspecialchars($urlPage($page + 1)) ?>">Suivant →</a>
                            <?php endif; ?>
                        </nav>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>

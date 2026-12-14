<!DOCTYPE html>
<html lang="<?= Langue::courante() ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('produits.titre') ?> - Gargote</title>
    <link rel="stylesheet" href="/css/app.css">
</head>

<body>
    <?php $sectionActive = 'produits'; require __DIR__ . '/../partials/header.php'; require_once __DIR__ . '/../partials/vignette.php'; ?>

    <main class="page-shell">
        <div class="breadcrumbs" aria-label="Fil d’Ariane">
            <a href="/">Accueil</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Produits</span>
        </div>

        <section class="page-heading" aria-labelledby="page-title">
            <div>
                <p class="eyebrow"><?= t('page.espace_gestion') ?></p>
                <h1 id="page-title"><?= t('produits.titre') ?></h1>
                <p class="subtitle"><?= t('produits.sous_titre') ?></p>
            </div>

            <div class="heading-actions">
                <span class="count-badge">
                    <?= (int) $nombreProduits ?>
                    produit<?= $nombreProduits === 1 ? '' : 's' ?>
                </span>

                <?php if ($peutModifier): ?>
                    <a class="back-link" href="/suppressions">Gérer les suppressions</a>
                    <a class="back-link" href="/corbeille">Corbeille</a>
                    <a class="primary-link" href="/produits/nouveau">
                        + <span>Nouveau produit</span>
                    </a>
                <?php endif; ?>
            </div>
        </section>

        <?php if ($flash !== null): ?>
            <div class="flash-message" role="status">
                <?= htmlspecialchars($flash, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <section class="panel" aria-labelledby="list-title">
            <div class="panel-heading">
                <div>
                    <h2 id="list-title">Liste des produits</h2>
                    <p>Catalogue des produits commercialisés</p>
                </div>
            </div>

            <?php require __DIR__ . '/../partials/filtres.php'; ?>
            <?php if ($produits === []): ?>
                <div class="empty-state">
                    <?php if ($filtres): ?>
                        <h3>Aucun résultat ne correspond à vos critères</h3>
                        <p>Modifiez votre recherche ou réinitialisez les filtres.</p>
                    <?php else: ?>
                    <span class="empty-icon" aria-hidden="true">◎</span>
                    <h3>Aucun produit pour le moment</h3>
                    <p>Les produits enregistrés apparaîtront dans cette liste.</p>
                    <?php endif; ?>
                </div>
            <?php else: ?>

                <div class="table-scroll" tabindex="0" role="region"
                    aria-label="Liste des produits, défilement horizontal possible">

                    <table>
                        <thead>
                            <tr>
                                <th>
                                    <a href="<?= htmlspecialchars($urlTri('nom'), ENT_QUOTES, 'UTF-8') ?>">
                                        Produit<?= $indicateurTri('nom') ?>
                                    </a>
                                </th>

                                <th>
                                    <a href="<?= htmlspecialchars($urlTri('categorie'), ENT_QUOTES, 'UTF-8') ?>">
                                        Catégorie<?= $indicateurTri('categorie') ?>
                                    </a>
                                </th>

                                <th>
                                    <a href="<?= htmlspecialchars($urlTri('prix'), ENT_QUOTES, 'UTF-8') ?>">
                                        Prix<?= $indicateurTri('prix') ?>
                                    </a>
                                </th>

                                <th>
                                    <a href="<?= htmlspecialchars($urlTri('stock'), ENT_QUOTES, 'UTF-8') ?>">
                                        Stock<?= $indicateurTri('stock') ?>
                                    </a>
                                </th>

                                <th>
                                    <a href="<?= htmlspecialchars($urlTri('disponibilite'), ENT_QUOTES, 'UTF-8') ?>">
                                        Disponibilité<?= $indicateurTri('disponibilite') ?>
                                    </a>
                                </th>

                                <?php if ($peutModifier): ?>
                                    <th>Actions</th>
                                <?php endif; ?>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($produits as $produit): ?>
                                <tr>
                                    <td class="client-name">
                                        <?= vignettePlat((string) $produit['categorie']) ?>
                                        <a class="client-detail-link"
                                            href="/produits/<?= (int) $produit['id_produit'] ?>">
                                            <?= htmlspecialchars(
                                                (string) $produit['nom'],
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>
                                        </a>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            (string) $produit['categorie'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </td>

                                    <td>
                                        <strong>
                                            <?= number_format(
                                                (int) $produit['prix'],
                                                0,
                                                ',',
                                                ' '
                                            ) ?> Ar
                                        </strong>
                                    </td>

                                    <td>
                                        <?= (int) $produit['stock'] ?>
                                    </td>

                                    <td>
                                        <?php if ((int) $produit['disponible'] === 1): ?>
                                            <span class="count-badge">Disponible</span>
                                        <?php else: ?>
                                            <span class="muted">Indisponible</span>
                                        <?php endif; ?>
                                    </td>

                                    <?php if ($peutModifier): ?>
                                        <td class="row-actions">
                                            <a class="text-action"
                                                href="/produits/<?= (int) $produit['id_produit'] ?>/modifier">
                                                Modifier
                                            </a>
                                            <a class="text-action danger-action" href="/suppressions/produits/<?= (int) $produit['id_produit'] ?>/archiver">Supprimer</a>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="pagination-bar">
                    <p class="results-summary">
                        Affichage de
                        <strong>
                            <?= (int) $premierResultat ?>–<?= (int) $dernierResultat ?>
                        </strong>
                        sur
                        <strong><?= (int) $nombreProduits ?></strong>
                        produits
                    </p>

                    <?php if ($nombrePages > 1): ?>
                        <nav class="pagination" aria-label="Pagination des produits">

                            <?php if ($page > 1): ?>
                                <a href="<?= htmlspecialchars($urlPage($page - 1), ENT_QUOTES, 'UTF-8') ?>">
                                    Précédent
                                </a>
                            <?php else: ?>
                                <span class="page-link disabled" aria-disabled="true">
                                    ← <span>Précédent</span>
                                </span>
                            <?php endif; ?>

                            <span class="page-indicator">
                                Page <strong><?= (int) $page ?></strong>
                                sur <?= (int) $nombrePages ?>
                            </span>

                            <?php if ($page < $nombrePages): ?>
                                <a href="<?= htmlspecialchars($urlPage($page + 1), ENT_QUOTES, 'UTF-8') ?>">
                                    Suivant
                                </a>
                            <?php else: ?>
                                <span class="page-link disabled" aria-disabled="true">
                                    <span>Suivant</span> →
                                </span>
                            <?php endif; ?>

                        </nav>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </section>

        <footer class="page-footer">
            Gargote Snack <span aria-hidden="true">·</span> Gestion des produits
        </footer>
    </main>
</body>
</html>

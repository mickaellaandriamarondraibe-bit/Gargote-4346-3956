<?php
$echapper = static fn ($valeur): string =>
    htmlspecialchars((string) ($valeur ?? ''), ENT_QUOTES, 'UTF-8');
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $echapper($produit['nom']) ?> - Produits - Gargote</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>

    <?php $sectionActive = 'produits'; require __DIR__ . '/../partials/header.php'; ?>

    <main class="page-shell">

        <div class="breadcrumbs" aria-label="Fil d’Ariane">
            <a href="/">Accueil</a>
            <span aria-hidden="true">/</span>
            <a href="/produits">Produits</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Fiche produit</span>
        </div>

        <section class="page-heading" aria-labelledby="page-title">
            <div>
                <p class="eyebrow">
                    FICHE PRODUIT · N° <?= (int) $produit['id_produit'] ?>
                </p>

                <h1 id="page-title">
                    <?= $echapper($produit['nom']) ?>
                </h1>

                <p class="subtitle">
                    Informations détaillées du produit.
                </p>
            </div>

            <div class="heading-actions">
                <a class="back-link" href="/produits">
                    ← <span>Retour à la liste</span>
                </a>

                <?php if ($peutModifier): ?>
                    <a class="primary-link"
                       href="/produits/<?= (int) $produit['id_produit'] ?>/modifier">
                        Modifier
                    </a>
                    <a class="delete-link" href="/suppressions/produits/<?= (int) $produit['id_produit'] ?>/archiver">Supprimer</a>
                <?php endif; ?>
            </div>
        </section>

        <?php if ($flash !== null): ?>
            <div class="flash-message" role="status">
                <?= $echapper($flash) ?>
            </div>
        <?php endif; ?>

        <section class="panel detail-panel" aria-labelledby="product-title">

            <div class="panel-heading">
                <div>
                    <h2 id="product-title">Informations du produit</h2>
                    <p>Caractéristiques et informations commerciales</p>
                </div>
            </div>

            <dl class="detail-list">

                <div class="detail-row">
                    <dt>Nom du produit</dt>
                    <dd><?= $echapper($produit['nom']) ?></dd>
                </div>

                <div class="detail-row">
                    <dt>Catégorie</dt>
                    <dd><?= $echapper($produit['categorie']) ?></dd>
                </div>

                <div class="detail-row">
                    <dt>Description</dt>
                    <dd>
                        <?= $produit['description'] !== null
                            && $produit['description'] !== ''
                            ? nl2br($echapper($produit['description']))
                            : '<span class="muted">Aucune description renseignée</span>' ?>
                    </dd>
                </div>

                <div class="detail-row">
                    <dt>Prix de vente</dt>
                    <dd>
                        <strong>
                            <?= number_format(
                                (int) $produit['prix'],
                                0,
                                ',',
                                ' '
                            ) ?> Ar
                        </strong>
                    </dd>
                </div>

                <div class="detail-row">
                    <dt>Stock disponible</dt>
                    <dd><?= (int) $produit['stock'] ?></dd>
                </div>

                <div class="detail-row">
                    <dt>Disponibilité commerciale</dt>
                    <dd>
                        <?php if ((int) $produit['disponible'] === 1): ?>
                            <span class="count-badge">Disponible</span>
                        <?php else: ?>
                            <span class="muted">Indisponible</span>
                        <?php endif; ?>
                    </dd>
                </div>

            </dl>
        </section>

        <footer class="page-footer">
            Gargote Snack <span aria-hidden="true">·</span> Gestion des produits
        </footer>

    </main>
</body>
</html>

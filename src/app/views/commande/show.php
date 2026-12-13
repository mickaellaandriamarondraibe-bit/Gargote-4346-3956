<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commande n° <?= $infos['id_commande'] ?> - Gargote</title>
    <link rel="stylesheet" href="/css/app.css">
    <link rel="stylesheet" href="/css/commandes.css">
</head>
<body>
    <?php $sectionActive = 'commandes'; require __DIR__ . '/../partials/header.php'; require_once __DIR__ . '/../partials/vignette.php'; ?>

    <main class="page-shell">
        <div class="breadcrumbs" aria-label="Fil d’Ariane">
            <a href="/">Accueil</a>
            <span aria-hidden="true">/</span>
            <a href="/commandes">Commandes</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Commande n° <?= (int) $infos['id_commande'] ?></span>
        </div>

        <section class="page-heading">
            <div>
                <p class="eyebrow">ESPACE DE GESTION</p>
                <h1>Commande n° <?= $infos['id_commande'] ?></h1>
                <p class="subtitle">
                    Client : <strong><?= htmlspecialchars($infos['client']) ?></strong>
                    · <span class="statut statut-<?= $infos['statut'] ?>"><?= htmlspecialchars($infos['statut_libelle']) ?></span>
                </p>
            </div>
            <div class="heading-actions">
                <a class="back-link" href="/commandes">← <span>Retour à la liste</span></a>
                <?php if ($peutModifier): ?>
                    <a class="primary-link" href="/commandes/<?= $infos['id_commande'] ?>/modifier">Modifier les produits</a>
                <?php endif; ?>
            </div>
        </section>

        <?php if ($message): ?>
            <div class="flash-message" role="status"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <section class="panel">
            <?php if ($lignes === []): ?>
                <div class="empty-state">
                    <h3>Aucun produit dans cette commande</h3>
                </div>
            <?php else: ?>
                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Quantité</th>
                                <th>Prix unitaire</th>
                                <th>Sous-total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($lignes as $ligne): ?>
                                <tr>
                                    <td><?= vignettePlat($ligne['categorie']) ?><?= htmlspecialchars($ligne['nom']) ?></td>
                                    <td><?= $ligne['quantite'] ?></td>
                                    <td><?= number_format($ligne['prix_unitaire'], 0, ',', ' ') ?> Ar</td>
                                    <td><?= number_format($ligne['quantite'] * $ligne['prix_unitaire'], 0, ',', ' ') ?> Ar</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
            <p class="commande-total">Total : <strong><?= number_format($infos['montant_total'], 0, ',', ' ') ?> Ar</strong></p>
        </section>

        <?php if ($actions): ?>
            <div class="commande-actions">
                <?php foreach ($actions as $statut => $texte): ?>
                    <form action="/commandes/<?= $infos['id_commande'] ?>/statut" method="post"
                        <?= $statut === 'cancelled' ? 'onsubmit="return confirm(\'Annuler cette commande ?\')"' : '' ?>>
                        <input type="hidden" name="_csrf" value="<?= htmlspecialchars($jetonCsrf) ?>">
                        <input type="hidden" name="statut" value="<?= $statut ?>">
                        <button class="<?= $statut === 'cancelled' ? 'delete-button' : 'primary-link submit-button' ?>" type="submit"><?= $texte ?></button>
                    </form>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <section class="panel">
            <div class="panel-heading"><h2>Historique des statuts</h2></div>
            <?php if ($historique === []): ?>
                <p class="empty-state">Aucun changement de statut pour le moment.</p>
            <?php else: ?>
                <div class="table-scroll">
                    <table>
                        <thead><tr><th>Date</th><th>Ancien statut</th><th>Nouveau statut</th><th>Par</th></tr></thead>
                        <tbody>
                        <?php foreach ($historique as $h): ?>
                            <tr>
                                <td><?= htmlspecialchars($h['date_changement']) ?></td>
                                <td><?= htmlspecialchars($h['ancien']) ?></td>
                                <td><?= htmlspecialchars($h['nouveau']) ?></td>
                                <td><?= htmlspecialchars($h['auteur'] ?? 'Compte supprimé') ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>

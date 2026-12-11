<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commandes - Gargote</title>
    <link rel="stylesheet" href="/css/app.css">
    <link rel="stylesheet" href="/css/commandes.css">
</head>
<body>
    <?php $sectionActive = 'commandes'; require __DIR__ . '/../partials/header.php'; ?>

    <main class="page-shell">
        <section class="page-heading">
            <div>
                <p class="eyebrow">ESPACE DE GESTION</p>
                <h1>Commandes</h1>
                <p class="subtitle">Les plus récentes en premier.</p>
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
            <?php if ($commandes === []): ?>
                <div class="empty-state">
                    <h3>Aucune commande pour le moment</h3>
                    <p>Les commandes saisies apparaîtront ici.</p>
                </div>
            <?php else: ?>
                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th>N°</th>
                                <th>Date</th>
                                <th>Client</th>
                                <th>Statut</th>
                                <th>Total</th>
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
            <?php endif; ?>
        </section>
    </main>
</body>
</html>

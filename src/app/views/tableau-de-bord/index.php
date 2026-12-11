<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - Gargote</title>
    <link rel="stylesheet" href="/css/app.css">
    <link rel="stylesheet" href="/css/commandes.css">
    <link rel="stylesheet" href="/css/tableau-de-bord.css">
</head>
<body>
    <?php $sectionActive = 'tableau-de-bord'; require __DIR__ . '/../partials/header.php'; ?>

    <main class="page-shell">
        <section class="page-heading">
            <div>
                <p class="eyebrow">ESPACE DE GESTION</p>
                <h1>Tableau de bord</h1>
                <p class="subtitle">L'activité du jour en un coup d'œil.</p>
            </div>
        </section>

        <div class="indicateurs">
            <div class="panel indicateur">
                <span>Commandes du jour</span>
                <strong><?= count($commandesDuJour) ?></strong>
            </div>
            <div class="panel indicateur">
                <span>Chiffre d'affaires du jour</span>
                <strong><?= number_format($chiffreAffaires, 0, ',', ' ') ?> Ar</strong>
                <small>Commandes validées ou livrées</small>
            </div>
        </div>

        <section class="panel">
            <h2 class="titre-section">Commandes du jour</h2>
            <?php if ($commandesDuJour === []): ?>
                <p class="subtitle titre-section">Aucune commande aujourd'hui.</p>
            <?php else: ?>
                <div class="table-scroll"><table>
                    <thead>
                        <tr><th>N°</th><th>Heure</th><th>Client</th><th>Statut</th><th>Total</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($commandesDuJour as $c): ?>
                            <tr>
                                <td><a class="client-detail-link" href="/commandes/<?= $c['id_commande'] ?>">#<?= $c['id_commande'] ?></a></td>
                                <td><?= date('H:i', strtotime($c['date_commande'])) ?></td>
                                <td><?= htmlspecialchars($c['client']) ?></td>
                                <td><span class="statut statut-<?= $c['statut'] ?>"><?= htmlspecialchars($c['statut_libelle']) ?></span></td>
                                <td><?= number_format($c['montant_total'], 0, ',', ' ') ?> Ar</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table></div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>

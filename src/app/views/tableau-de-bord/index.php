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
                <p class="subtitle">L'activité de la période en un coup d'œil.</p>
            </div>
            <form class="heading-actions periode-form" method="get" action="/tableau-de-bord">
                <label for="periode">Période</label>
                <select id="periode" name="periode" onchange="this.form.submit()">
                    <?php foreach ($periodes as $code => [$jours, $texte]): ?>
                        <option value="<?= $code ?>" <?= $code === $periode ? 'selected' : '' ?>><?= $texte ?></option>
                    <?php endforeach; ?>
                </select>
                <noscript><button class="primary-link" type="submit">Afficher</button></noscript>
            </form>
        </section>

        <div class="indicateurs">
            <div class="panel indicateur">
                <span>Commandes · <?= $periodes[$periode][1] ?></span>
                <strong><?= count($commandes) ?></strong>
            </div>
            <div class="panel indicateur">
                <span>Chiffre d'affaires · <?= $periodes[$periode][1] ?></span>
                <strong><?= number_format($chiffreAffaires, 0, ',', ' ') ?> Ar</strong>
                <small>Commandes validées ou livrées</small>
            </div>
            <div class="panel indicateur">
                <span>Commandes en attente / Non livré </span>
                <strong><?= $enAttente ?></strong>
                <small>Brouillons et validées, toutes dates</small>
            </div>
        </div>

        <section class="panel">
            <h2 class="titre-section">Commandes · <?= $periodes[$periode][1] ?></h2>
            <?php if ($commandes === []): ?>
                <p class="subtitle titre-section">Aucune commande sur cette période.</p>
            <?php else: ?>
                <div class="table-scroll"><table>
                    <thead>
                        <tr><th>N°</th><th>Date</th><th>Client</th><th>Statut</th><th>Total</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($commandes as $c): ?>
                            <tr>
                                <td><a class="client-detail-link" href="/commandes/<?= $c['id_commande'] ?>">#<?= $c['id_commande'] ?></a></td>
                                <td><?= date('d/m/Y H:i', strtotime($c['date_commande'])) ?></td>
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

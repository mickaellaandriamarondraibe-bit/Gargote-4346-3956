<!DOCTYPE html>
<html lang="<?= Langue::courante() ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('tdb.titre') ?> - Gargote</title>
    <link rel="stylesheet" href="/css/app.css">
    <link rel="stylesheet" href="/css/commandes.css">
    <link rel="stylesheet" href="/css/tableau-de-bord.css">
</head>
<body>
    <?php $sectionActive = 'tableau-de-bord'; require __DIR__ . '/../partials/header.php'; ?>

    <main class="page-shell">
        <section class="page-heading">
            <div>
                <p class="eyebrow"><?= t('page.espace_gestion') ?></p>
                <h1><?= t('tdb.titre') ?></h1>
                <p class="subtitle"><?= t('tdb.sous_titre') ?></p>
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

        <?php if ($stockBas): ?>
            <section class="panel alerte" role="status">
                <span class="alerte-icone" aria-hidden="true">⚠</span>
                <div>
                    <h2>Alerte · Stock bas : <?= count($stockBas) ?> produit(s) à <?= $seuilStock ?> unités ou moins</h2>
                    <ul>
                        <?php foreach ($stockBas as $p): ?>
                            <li><?= htmlspecialchars($p['nom']) ?> : <?= (int) $p['stock'] ?> restant(s)</li>
                        <?php endforeach; ?>
                    </ul>
                    <a class="text-action" href="/produits?stock_max=<?= $seuilStock ?>">Voir ces produits dans la liste →</a>
                </div>
            </section>
        <?php endif; ?>

        <?php if ($enRetard): ?>
            <section class="panel alerte" role="status">
                <span class="alerte-icone" aria-hidden="true">⏱</span>
                <div>
                    <h2>Alerte · Commandes en retard : <?= count($enRetard) ?> non livrée(s) depuis plus de <?= $delaiRetard ?> heures</h2>
                    <ul>
                        <?php foreach ($enRetard as $c): ?>
                            <li>Commande n° <?= (int) $c['id_commande'] ?> · <?= htmlspecialchars($c['client']) ?> · <?= htmlspecialchars($c['statut_libelle']) ?> depuis le <?= htmlspecialchars($c['date_commande']) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <a class="text-action" href="/commandes?retard=<?= $delaiRetard ?>">Voir ces commandes dans la liste →</a>
                </div>
            </section>
        <?php endif; ?>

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

        <section class="panel graphique-panel">
            <?php
            // Échelle arrondie (1, 2 ou 5 × 10^n) pour des repères lisibles.
            $plusHaut = max(max($graphique), 1);
            $pas = 10 ** floor(log10($plusHaut / 4));
            foreach ([1, 2, 5, 10] as $m) {
                if ($plusHaut / ($pas * $m) <= 4) { $pas *= $m; break; }
            }
            $max = $pas * 4;
            $saut = count($graphique) > 10 ? 5 : 1; // une date sur 5 si la période est longue
            ?>
            <div class="graphique-entete">
                <h2>Chiffre d'affaires par jour</h2>
                <p><?= number_format(array_sum($graphique), 0, ',', ' ') ?> Ar sur <?= count($graphique) ?> jours</p>
            </div>
            <div class="graphique">
                <div class="graphique-axe">
                    <?php for ($r = 4; $r >= 0; $r--): ?>
                        <span><?= number_format($pas * $r, 0, ',', ' ') ?></span>
                    <?php endfor; ?>
                </div>
                <div class="graphique-zone">
                    <?php $n = 0; foreach ($graphique as $jour => $montant): ?>
                        <div class="barre-colonne" title="<?= date('d/m', strtotime($jour)) ?> : <?= number_format($montant, 0, ',', ' ') ?> Ar">
                            <div class="barre" style="height: <?= round($montant / $max * 100, 1) ?>%"></div>
                            <span class="barre-jour"><?= ($n++ % $saut === 0) || $jour === date('Y-m-d') ? date('d/m', strtotime($jour)) : '' ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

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
                                <td><span class="avatar" aria-hidden="true"><?= mb_strtoupper(mb_substr($c['client'], 0, 1)) ?></span><?= htmlspecialchars($c['client']) ?></td>
                                <td><span class="statut statut-<?= $c['statut'] ?>"><?= htmlspecialchars($c['statut_libelle']) ?></span></td>
                                <td><?= number_format($c['montant_total'], 0, ',', ' ') ?> Ar</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4"><?= count($commandes) ?> commande(s) · chiffre d'affaires (validées ou livrées)</td>
                            <td><strong><?= number_format($chiffreAffaires, 0, ',', ' ') ?> Ar</strong></td>
                        </tr>
                    </tfoot>
                </table></div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>

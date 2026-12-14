<!DOCTYPE html>
<html lang="<?= Langue::courante() ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('clients.titre') ?> - Gargote</title>
    <link rel="stylesheet" href="/css/app.css">
</head>

<body>
    <?php $sectionActive = 'clients';
    require __DIR__ . '/../partials/header.php'; ?>

    <main class="page-shell">
        <div class="breadcrumbs" aria-label="Fil d’Ariane">
            <a href="/">Accueil</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Clients</span>
        </div>

        <section class="page-heading" aria-labelledby="page-title">
            <div>
                <p class="eyebrow"><?= t('page.espace_gestion') ?></p>
                <h1 id="page-title"><?= t('clients.titre') ?></h1>
                <p class="subtitle"><?= t('clients.sous_titre') ?></p>
            </div>
            <div class="heading-actions">
                <span class="count-badge"><?= (int) $nombreClients ?> client<?= $nombreClients === 1 ? '' : 's' ?></span>
                <?php if (($_SESSION['utilisateur']['role'] ?? '') === 'administrateur'): ?>
                    <a class="back-link" href="/suppressions">Gérer les suppressions</a>
                <?php endif; ?>
                <?php if (in_array($_SESSION['utilisateur']['role'] ?? '', ['gestionnaire', 'administrateur'], true)): ?>
                    <a class="back-link" href="/corbeille">Corbeille</a>
                <?php endif; ?>
                <a class="primary-link" href="/clients/nouveau">+ <span>Nouveau client</span></a>
            </div>
        </section>

        <?php if ($flash !== null): ?>
            <div class="flash-message" role="status"><?= htmlspecialchars($flash, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <section class="panel" aria-labelledby="list-title">
            <div class="panel-heading">
                <div>
                    <h2 id="list-title">Liste des clients</h2>
                    <p>Nom et coordonnées</p>
                </div>
            </div>

            <?php require __DIR__ . '/../partials/filtres.php'; ?>
            <?php if ($clients === []): ?>
                <div class="empty-state">
                    <?php if ($filtres): ?>
                        <h3>Aucun résultat ne correspond à vos critères</h3>
                        <p>Modifiez votre recherche ou réinitialisez les filtres.</p>
                    <?php else: ?>
                    <span class="empty-icon" aria-hidden="true">◎</span>
                    <h3>Aucun client pour le moment</h3>
                    <p>Les clients enregistrés apparaîtront dans cette liste.</p>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="table-scroll" tabindex="0" role="region" aria-label="Liste des clients, défilement horizontal possible">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">
                                    <a href="<?= htmlspecialchars($urlTri('nom'), ENT_QUOTES, 'UTF-8') ?>">
                                        Nom<?= htmlspecialchars($indicateurTri('nom'), ENT_QUOTES, 'UTF-8') ?>
                                    </a>
                                </th>

                                <th scope="col">
                                    <a href="<?= htmlspecialchars($urlTri('email'), ENT_QUOTES, 'UTF-8') ?>">
                                        Adresse e-mail<?= htmlspecialchars($indicateurTri('email'), ENT_QUOTES, 'UTF-8') ?>
                                    </a>
                                </th>

                                <th scope="col">
                                    <a href="<?= htmlspecialchars($urlTri('telephone'), ENT_QUOTES, 'UTF-8') ?>">
                                        Téléphone<?= htmlspecialchars($indicateurTri('telephone'), ENT_QUOTES, 'UTF-8') ?>
                                    </a>
                                </th>

                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($clients as $client): ?>
                                <tr>
                                    <td class="client-name"><a class="client-detail-link" href="/clients/<?= (int) $client['id_client'] ?>"><?= htmlspecialchars((string) $client['nom'], ENT_QUOTES, 'UTF-8') ?></a></td>
                                    <td>
                                        <?php if (!empty($client['e_mail'])): ?>
                                            <a class="contact-link" href="mailto:<?= htmlspecialchars((string) $client['e_mail'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string) $client['e_mail'], ENT_QUOTES, 'UTF-8') ?></a>
                                        <?php else: ?>
                                            <span class="muted">Non renseigné</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($client['num_tel'])): ?>
                                            <a class="contact-link" href="tel:<?= htmlspecialchars((string) $client['num_tel'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string) $client['num_tel'], ENT_QUOTES, 'UTF-8') ?></a>
                                        <?php else: ?>
                                            <span class="muted">Non renseigné</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="row-actions">
                                        <a class="text-action" href="/clients/<?= (int) $client['id_client'] ?>/modifier">Modifier</a>
                                        <?php if ($peutSupprimer): ?>
                                            <a class="text-action danger-action" href="/clients/<?= (int) $client['id_client'] ?>/supprimer">Supprimer</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="pagination-bar">
                    <p class="results-summary">Affichage de <strong><?= (int) $premierResultat ?>–<?= (int) $dernierResultat ?></strong> sur <strong><?= (int) $nombreClients ?></strong> clients</p>
                    <?php if ($nombrePages > 1): ?>
                        <nav class="pagination" aria-label="Pagination des clients">
                            <?php if ($page > 1): ?>
                                <a class="page-link"
                                    href="<?= htmlspecialchars($urlPage($page - 1), ENT_QUOTES, 'UTF-8') ?>"
                                    rel="prev"
                                    aria-label="Page précédente">
                                    ← <span>Précédent</span>
                                </a> <?php else: ?>
                                <span class="page-link disabled" aria-disabled="true">← <span>Précédent</span></span>
                            <?php endif; ?>

                            <span class="page-indicator">Page <strong><?= (int) $page ?></strong> sur <?= (int) $nombrePages ?></span>

                            <?php if ($page < $nombrePages): ?>
                                <a class="page-link"
                                    href="<?= htmlspecialchars($urlPage($page + 1), ENT_QUOTES, 'UTF-8') ?>"
                                    rel="next"
                                    aria-label="Page suivante">
                                    <span>Suivant</span> →
                                </a> <?php else: ?>
                                <span class="page-link disabled" aria-disabled="true"><span>Suivant</span> →</span>
                            <?php endif; ?>
                        </nav>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </section>

        <footer class="page-footer">Gargote Snack <span aria-hidden="true">·</span> Gestion de la clientèle</footer>
    </main>
</body>

</html>
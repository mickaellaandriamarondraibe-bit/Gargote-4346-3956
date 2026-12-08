<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clients - Gargote</title>
    <link rel="stylesheet" href="/css/clients.css">
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="/" aria-label="Gargote, accueil">
                <span class="brand-mark" aria-hidden="true">G</span>
                <span>Gargote</span>
            </a>
            <nav aria-label="Navigation principale">
                <a class="nav-link active" href="/clients" aria-current="page">Clients</a>
            </nav>
            <span class="header-context">Gestion</span>
        </div>
    </header>

    <main class="page-shell">
        <div class="breadcrumbs" aria-label="Fil d’Ariane">
            <a href="/">Accueil</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Clients</span>
        </div>

        <section class="page-heading" aria-labelledby="page-title">
            <div>
                <p class="eyebrow">ESPACE DE GESTION</p>
                <h1 id="page-title">Clients</h1>
                <p class="subtitle">Retrouvez les coordonnées de votre clientèle.</p>
            </div>
            <div class="heading-actions">
                <span class="count-badge"><?= (int) $nombreClients ?> client<?= $nombreClients === 1 ? '' : 's' ?></span>
                <a class="primary-link" href="/clients/nouveau">+ <span>Nouveau client</span></a>
            </div>
        </section>

        <?php if ($flash !== null): ?>
            <div class="flash-message" role="status"><?= htmlspecialchars($flash, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <?php if ($modeDemo): ?>
            <div class="demo-notice" role="status">
                <span class="notice-icon" aria-hidden="true">i</span>
                <p><strong>Mode démonstration</strong> — ces données sont temporaires et ne sont pas enregistrées.</p>
            </div>
        <?php endif; ?>

        <section class="panel" aria-labelledby="list-title">
            <div class="panel-heading">
                <div>
                    <h2 id="list-title">Liste des clients</h2>
                    <p>Nom et coordonnées</p>
                </div>
            </div>

            <?php if ($clients === []): ?>
                <div class="empty-state">
                    <span class="empty-icon" aria-hidden="true">◎</span>
                    <h3>Aucun client pour le moment</h3>
                    <p>Les clients enregistrés apparaîtront dans cette liste.</p>
                </div>
            <?php else: ?>
                <div class="table-scroll" tabindex="0" role="region" aria-label="Liste des clients, défilement horizontal possible">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">Nom</th>
                                <th scope="col">Adresse e-mail</th>
                                <th scope="col">Téléphone</th>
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
                                        <a class="text-action danger-action" href="/clients/<?= (int) $client['id_client'] ?>/supprimer">Supprimer</a>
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
                                <a class="page-link" href="?page=<?= $page - 1 ?>" rel="prev" aria-label="Page précédente">← <span>Précédent</span></a>
                            <?php else: ?>
                                <span class="page-link disabled" aria-disabled="true">← <span>Précédent</span></span>
                            <?php endif; ?>

                            <span class="page-indicator">Page <strong><?= (int) $page ?></strong> sur <?= (int) $nombrePages ?></span>

                            <?php if ($page < $nombrePages): ?>
                                <a class="page-link" href="?page=<?= $page + 1 ?>" rel="next" aria-label="Page suivante"><span>Suivant</span> →</a>
                            <?php else: ?>
                                <span class="page-link disabled" aria-disabled="true"><span>Suivant</span> →</span>
                            <?php endif; ?>
                        </nav>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </section>

        <footer class="page-footer">Gargote <span aria-hidden="true">·</span> Gestion de la clientèle</footer>
    </main>
</body>
</html>

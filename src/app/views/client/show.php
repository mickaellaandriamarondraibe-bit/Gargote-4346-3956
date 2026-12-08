<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars((string) $client['nom'], ENT_QUOTES, 'UTF-8') ?> - Clients - Gargote</title>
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
            <a href="/clients">Clients</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Fiche client</span>
        </div>

        <section class="page-heading" aria-labelledby="page-title">
            <div>
                <p class="eyebrow">FICHE CLIENT · N° <?= (int) $client['id_client'] ?></p>
                <h1 id="page-title"><?= htmlspecialchars((string) $client['nom'], ENT_QUOTES, 'UTF-8') ?></h1>
                <p class="subtitle">Coordonnées et informations de contact.</p>
            </div>
            <div class="heading-actions">
                <a class="back-link" href="/clients">← <span>Retour à la liste</span></a>
                <a class="primary-link" href="/clients/<?= (int) $client['id_client'] ?>/modifier">Modifier</a>
                <a class="delete-link" href="/clients/<?= (int) $client['id_client'] ?>/supprimer">Supprimer</a>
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

        <section class="panel detail-panel" aria-labelledby="contact-title">
            <div class="panel-heading">
                <div>
                    <h2 id="contact-title">Coordonnées</h2>
                    <p>Informations enregistrées pour ce client</p>
                </div>
            </div>
            <dl class="detail-list">
                <div class="detail-row">
                    <dt>Nom complet</dt>
                    <dd><?= htmlspecialchars((string) $client['nom'], ENT_QUOTES, 'UTF-8') ?></dd>
                </div>
                <div class="detail-row">
                    <dt>Adresse e-mail</dt>
                    <dd>
                        <?php if (!empty($client['e_mail'])): ?>
                            <a class="contact-link" href="mailto:<?= htmlspecialchars((string) $client['e_mail'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string) $client['e_mail'], ENT_QUOTES, 'UTF-8') ?></a>
                        <?php else: ?>
                            <span class="muted">Non renseignée</span>
                        <?php endif; ?>
                    </dd>
                </div>
                <div class="detail-row">
                    <dt>Numéro de téléphone</dt>
                    <dd>
                        <?php if (!empty($client['num_tel'])): ?>
                            <a class="contact-link" href="tel:<?= htmlspecialchars((string) $client['num_tel'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string) $client['num_tel'], ENT_QUOTES, 'UTF-8') ?></a>
                        <?php else: ?>
                            <span class="muted">Non renseigné</span>
                        <?php endif; ?>
                    </dd>
                </div>
            </dl>
        </section>

        <footer class="page-footer">Gargote <span aria-hidden="true">·</span> Gestion de la clientèle</footer>
    </main>
</body>
</html>

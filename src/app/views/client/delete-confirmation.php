<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmer la suppression - Gargote</title>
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
            <span aria-current="page">Confirmer la suppression</span>
        </div>

        <section class="confirm-panel" aria-labelledby="page-title">
            <span class="confirm-icon" aria-hidden="true">!</span>
            <p class="eyebrow">ACTION À CONFIRMER</p>
            <h1 id="page-title">Supprimer ce client ?</h1>
            <p>Le client <strong><?= htmlspecialchars((string) $client['nom'], ENT_QUOTES, 'UTF-8') ?></strong> sera retiré de la liste. Cette action ne peut pas être annulée.</p>

            <?php if ($modeDemo): ?>
                <div class="demo-notice" role="status">
                    <span class="notice-icon" aria-hidden="true">i</span>
                    <p>La suppression ne concerne que la session de démonstration en cours.</p>
                </div>
            <?php endif; ?>

            <form class="confirm-actions" action="/clients/<?= (int) $client['id_client'] ?>/supprimer" method="post">
                <input type="hidden" name="_csrf" value="<?= htmlspecialchars($jetonCsrf, ENT_QUOTES, 'UTF-8') ?>">
                <a class="back-link" href="/clients/<?= (int) $client['id_client'] ?>">Annuler</a>
                <button class="delete-button" type="submit">Oui, supprimer le client</button>
            </form>
        </section>

        <footer class="page-footer">Gargote <span aria-hidden="true">·</span> Gestion de la clientèle</footer>
    </main>
</body>
</html>

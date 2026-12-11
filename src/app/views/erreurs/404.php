<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page introuvable - Gargote</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <?php $sectionActive = ''; require __DIR__ . '/../partials/header.php'; ?>
    <main class="page-shell">
        <section class="not-found-panel" aria-labelledby="page-title">
            <p class="not-found-code">404</p>
            <h1 id="page-title">Page introuvable</h1>
            <p>L’adresse demandée n’existe pas. Revenez à l’accueil pour poursuivre votre navigation.</p>
            <a class="primary-link" href="/">Retour à l’accueil</a>
        </section>
        <footer class="page-footer">Gargote Snack <span aria-hidden="true">·</span> Le goût authentique de la rue</footer>
    </main>
</body>
</html>

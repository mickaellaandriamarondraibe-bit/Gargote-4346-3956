<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Erreur du serveur - Gargote</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <?php $sectionActive = ''; require __DIR__ . '/../partials/header.php'; ?>
    <main class="page-shell">
        <section class="not-found-panel" aria-labelledby="page-title">
            <p class="not-found-code">500</p>
            <h1 id="page-title">Un problème est survenu</h1>
            <p>L’action n’a pas pu aboutir. Réessayez dans un instant ou revenez à l’accueil.</p>
            <a class="primary-link" href="/">Retour à l’accueil</a>
        </section>
        <footer class="page-footer">Gargote Snack <span aria-hidden="true">·</span> Le goût authentique de la rue</footer>
    </main>
</body>
</html>

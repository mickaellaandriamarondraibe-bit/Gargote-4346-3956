<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Action refusée - Gargote</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <?php $sectionActive = 'clients'; require __DIR__ . '/../partials/header.php'; ?>
    <main class="page-shell">
        <section class="not-found-panel" aria-labelledby="page-title">
            <p class="not-found-code">403</p>
            <h1 id="page-title">Action refusée</h1>
            <p>Le formulaire a expiré ou n’est plus valide. Revenez en arrière et réessayez.</p>
            <a class="primary-link" href="/clients">Retour à la liste des clients</a>
        </section>
        <footer class="page-footer">Gargote Snack <span aria-hidden="true">·</span> Accès sécurisé</footer>
    </main>
</body>
</html>

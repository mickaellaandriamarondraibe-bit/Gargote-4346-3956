<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accès interdit - Gargote</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <?php $sectionActive = ''; require __DIR__ . '/../partials/header.php'; ?>
    <main class="page-shell">
        <section class="not-found-panel" aria-labelledby="page-title">
            <p class="not-found-code">403</p>
            <h1 id="page-title">Accès interdit</h1>
            <p><?= htmlspecialchars($message ?? 'Votre rôle ne permet pas d’accéder à cette page.', ENT_QUOTES, 'UTF-8') ?></p>
            <a class="primary-link" href="/">Retour à l’accueil</a>
        </section>
        <footer class="page-footer">Gargote Snack <span aria-hidden="true">·</span> Accès sécurisé</footer>
    </main>
</body>
</html>

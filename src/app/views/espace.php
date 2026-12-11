<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titre, ENT_QUOTES, 'UTF-8') ?> - Gargote</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <?php
    $sectionActive = $titre === 'Administration' ? 'administration' : ($titre === 'Espace gestionnaire' ? 'gestion' : 'espace');
    require __DIR__ . '/partials/header.php';
    ?>
    <main class="page-shell narrow-shell">
        <section class="page-heading" aria-labelledby="page-title">
            <div>
                <p class="eyebrow">ESPACE RÉSERVÉ</p>
                <h1 id="page-title"><?= htmlspecialchars($titre, ENT_QUOTES, 'UTF-8') ?></h1>
                <p class="subtitle"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
            </div>
        </section>
        <section class="panel simple-panel">
            <p>Utilisez la navigation principale pour accéder aux fonctionnalités autorisées pour votre rôle.</p>
            <a class="primary-link" href="/clients">Accéder aux clients</a>
        </section>
        <footer class="page-footer">Gargote Snack <span aria-hidden="true">·</span> Espace de gestion</footer>
    </main>
</body>
</html>

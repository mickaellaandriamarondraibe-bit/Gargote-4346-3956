<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client introuvable - Gargote</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <?php $sectionActive = 'clients'; require __DIR__ . '/../partials/header.php'; ?>

    <main class="page-shell">
        <div class="breadcrumbs" aria-label="Fil d’Ariane">
            <a href="/">Accueil</a>
            <span aria-hidden="true">/</span>
            <a href="/clients">Clients</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Introuvable</span>
        </div>

        <section class="not-found-panel" aria-labelledby="page-title">
            <p class="not-found-code">404</p>
            <h1 id="page-title">Client introuvable</h1>
            <p>Ce client n’existe pas ou n’est plus disponible. Vérifiez l’adresse ou revenez à la liste des clients.</p>
            <a class="primary-link" href="/clients">Retourner à la liste des clients</a>
        </section>

        <footer class="page-footer">Gargote Snack <span aria-hidden="true">·</span> Gestion de la clientèle</footer>
    </main>
</body>
</html>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Gargote</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <?php $sectionActive = 'connexion'; require __DIR__ . '/../partials/header.php'; ?>
    <main class="page-shell narrow-shell">
        <section class="page-heading" aria-labelledby="page-title">
            <div>
                <p class="eyebrow">ESPACE SÉCURISÉ</p>
                <h1 id="page-title">Connexion</h1>
                <p class="subtitle">Connectez-vous pour accéder aux outils de gestion.</p>
            </div>
        </section>
        <?php if ($erreur): ?>
            <div class="form-errors" role="alert"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>
        <form class="panel client-form" method="post" action="/connexion">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($jetonCsrf, ENT_QUOTES, 'UTF-8') ?>">
            <div class="form-field">
                <label for="email">Adresse e-mail</label>
                <input id="email" name="email" type="email" autocomplete="email" required value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="form-field">
                <label for="mot_de_passe">Mot de passe</label>
                <input id="mot_de_passe" name="mot_de_passe" type="password" autocomplete="current-password" required>
                <a href="/reset">Mot de passe oublié?</a>
            </div>
            <div class="form-actions">
                <a class="back-link" href="/inscription">Créer un compte</a>
                <button class="primary-link submit-button" type="submit">Se connecter</button>
            </div>
        </form>
        <footer class="page-footer">Gargote Snack <span aria-hidden="true">·</span> Accès sécurisé</footer>
    </main>
</body>
</html>

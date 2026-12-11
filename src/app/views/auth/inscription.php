<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Gargote</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <?php $sectionActive = 'inscription'; require __DIR__ . '/../partials/header.php'; ?>
    <main class="page-shell narrow-shell">
        <section class="page-heading" aria-labelledby="page-title">
            <div>
                <p class="eyebrow">NOUVEAU COMPTE</p>
                <h1 id="page-title">Créer un compte</h1>
                <p class="subtitle">Renseignez vos informations pour rejoindre l’équipe.</p>
            </div>
        </section>
        <?php if ($succes): ?>
            <div class="flash-message" role="status">Votre compte a été créé. Vous pouvez maintenant vous connecter.</div>
        <?php endif; ?>
        <?php if ($erreurs !== []): ?>
            <div class="form-errors" role="alert">
                <ul><?php foreach ($erreurs as $erreur): ?><li><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul>
            </div>
        <?php endif; ?>
        <form class="panel client-form" method="post" action="/inscription">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($jetonCsrf, ENT_QUOTES, 'UTF-8') ?>">
            <div class="form-field">
                <label for="nom_complet">Nom complet</label>
                <input id="nom_complet" name="nom_complet" type="text" minlength="2" maxlength="100" autocomplete="name" required value="<?= htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="form-field">
                <label for="email">Adresse e-mail</label>
                <input id="email" name="email" type="email" autocomplete="email" required value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="form-field">
                <label for="mot_de_passe">Mot de passe</label>
                <input id="mot_de_passe" name="mot_de_passe" type="password" minlength="8" autocomplete="new-password" required>
                <span class="field-hint">8 caractères minimum.</span>
            </div>
            <div class="form-field">
                <label for="confirmation_mot_de_passe">Confirmer le mot de passe</label>
                <input id="confirmation_mot_de_passe" name="confirmation_mot_de_passe" type="password" minlength="8" autocomplete="new-password" required>
            </div>
            <div class="form-actions">
                <a class="back-link" href="/connexion">J’ai déjà un compte</a>
                <button class="primary-link submit-button" type="submit">Créer mon compte</button>
            </div>
        </form>
        <footer class="page-footer">Gargote Snack <span aria-hidden="true">·</span> Rejoindre l’équipe</footer>
    </main>
</body>
</html>

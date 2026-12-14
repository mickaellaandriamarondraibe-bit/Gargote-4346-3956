<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réinitialiser le mot de passe - Gargote</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <?php $sectionActive = 'reset'; require __DIR__ . '/../partials/header.php'; ?>

    <main class="page-shell narrow-shell">
        <section class="page-heading" aria-labelledby="page-title">
            <div>
                <p class="eyebrow">SÉCURITÉ DU COMPTE</p>

                <?php if ($mode === 'demande'): ?>
                    <h1 id="page-title">Mot de passe oublié ?</h1>
                    <p class="subtitle">
                        Entrez votre adresse e-mail pour recevoir un lien de réinitialisation.
                    </p>
                <?php else: ?>
                    <h1 id="page-title">Nouveau mot de passe</h1>
                    <p class="subtitle">
                        Choisissez un nouveau mot de passe sécurisé.
                    </p>
                <?php endif; ?>
            </div>
        </section>

        <?php if ($succes): ?>
            <div class="flash-message" role="status">
                Si cette adresse correspond à un compte actif, un lien de réinitialisation sera envoyé.
                Vérifiez votre boîte e-mail.
            </div>
        <?php endif; ?>

        <?php if ($erreurs !== []): ?>
            <div class="form-errors" role="alert">
                <ul>
                    <?php foreach ($erreurs as $erreur): ?>
                        <li><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($mode === 'demande'): ?>
            <form class="panel client-form" method="post" action="/reset">
                <input type="hidden" name="_csrf"
                       value="<?= htmlspecialchars($jetonCsrf, ENT_QUOTES, 'UTF-8') ?>">

                <div class="form-field">
                    <label for="email">Adresse e-mail</label>
                    <input id="email" name="email" type="email"
                           autocomplete="email" required
                           value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>">
                </div>

                <div class="form-actions">
                    <a class="back-link" href="/connexion">Retour à la connexion</a>
                    <button class="primary-link submit-button" type="submit">
                        Envoyer le lien
                    </button>
                </div>
            </form>
        <?php else: ?>
            <form class="panel client-form" method="post"
                  action="/reset/<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>">

                <input type="hidden" name="_csrf"
                       value="<?= htmlspecialchars($jetonCsrf, ENT_QUOTES, 'UTF-8') ?>">

                <div class="form-field">
                    <label for="mot_de_passe">Nouveau mot de passe</label>
                    <input id="mot_de_passe" name="mot_de_passe"
                           type="password" minlength="8"
                           autocomplete="new-password" required>
                    <span class="field-hint">8 caractères minimum.</span>
                </div>

                <div class="form-field">
                    <label for="confirmation_mot_de_passe">
                        Confirmer le mot de passe
                    </label>
                    <input id="confirmation_mot_de_passe"
                           name="confirmation_mot_de_passe"
                           type="password" minlength="8"
                           autocomplete="new-password" required>
                </div>

                <div class="form-actions">
                    <a class="back-link" href="/connexion">Annuler</a>
                    <button class="primary-link submit-button" type="submit">
                        Modifier le mot de passe
                    </button>
                </div>
            </form>
        <?php endif; ?>

        <footer class="page-footer">
            Gargote Snack <span aria-hidden="true">·</span> Sécurité du compte
        </footer>
    </main>
</body>
</html>
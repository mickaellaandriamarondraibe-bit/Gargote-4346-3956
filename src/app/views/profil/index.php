<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profil - Gargote</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <?php $sectionActive = 'profil'; require __DIR__ . '/../partials/header.php'; ?>

    <main class="page-shell">
        <section class="page-heading">
            <div>
                <p class="eyebrow">MON COMPTE</p>
                <h1>Mon profil</h1>
                <p class="subtitle">Rôle : <strong><?= htmlspecialchars($role) ?></strong> (seul l'administrateur peut le changer).</p>
            </div>
        </section>

        <?php if ($message): ?>
            <div class="flash-message" role="status"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form class="panel client-form" action="/profil" method="post">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($jetonCsrf) ?>">

            <div class="form-field">
                <label for="nom_complet">Nom complet <span>*</span></label>
                <input id="nom_complet" name="nom_complet" type="text" maxlength="100" required
                    value="<?= htmlspecialchars($nom) ?>"
                    aria-invalid="<?= isset($erreurs['nom']) ? 'true' : 'false' ?>">
                <?php if (isset($erreurs['nom'])): ?>
                    <span class="field-error"><?= $erreurs['nom'] ?></span>
                <?php endif; ?>
            </div>

            <div class="form-field">
                <label for="email">Adresse e-mail <span>*</span></label>
                <input id="email" name="email" type="email" maxlength="254" required
                    value="<?= htmlspecialchars($email) ?>"
                    aria-invalid="<?= isset($erreurs['email']) ? 'true' : 'false' ?>">
                <?php if (isset($erreurs['email'])): ?>
                    <span class="field-error"><?= $erreurs['email'] ?></span>
                <?php endif; ?>
            </div>

            <div class="form-actions">
                <button class="primary-link submit-button" type="submit">Enregistrer</button>
            </div>
        </form>
    </main>
</body>
</html>

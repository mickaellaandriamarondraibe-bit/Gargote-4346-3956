<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profil - Gargote</title>
    <link rel="stylesheet" href="/css/app.css">
    <style>.profil-mdp { margin-top: 24px; } .profil-mdp h2 { margin: 0 0 8px; }</style>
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

        <form class="panel client-form profil-mdp" action="/profil/mot-de-passe" method="post">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($jetonCsrf) ?>">
            <h2>Changer le mot de passe</h2>

            <?php foreach ([
                'ancien' => ['ancien_mot_de_passe', 'Ancien mot de passe', 'current-password'],
                'nouveau' => ['nouveau_mot_de_passe', 'Nouveau mot de passe (8 caractères minimum)', 'new-password'],
                'confirmation' => ['confirmation', 'Confirmer le nouveau mot de passe', 'new-password'],
            ] as $cle => [$nomChamp, $texte, $auto]): ?>
                <div class="form-field">
                    <label for="<?= $nomChamp ?>"><?= $texte ?> <span>*</span></label>
                    <input id="<?= $nomChamp ?>" name="<?= $nomChamp ?>" type="password" required autocomplete="<?= $auto ?>"
                        aria-invalid="<?= isset($erreurs[$cle]) ? 'true' : 'false' ?>">
                    <?php if (isset($erreurs[$cle])): ?>
                        <span class="field-error"><?= $erreurs[$cle] ?></span>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

            <div class="form-actions">
                <button class="primary-link submit-button" type="submit">Changer le mot de passe</button>
            </div>
        </form>
    </main>
</body>
</html>

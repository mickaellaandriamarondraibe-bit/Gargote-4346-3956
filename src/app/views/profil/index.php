<!DOCTYPE html>
<html lang="<?= Langue::courante() ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('profil.titre') ?> - Gargote</title>
    <link rel="stylesheet" href="/css/app.css">
    <style>.profil-mdp { margin-top: 24px; } .profil-mdp h2 { margin: 0 0 8px; } .profil-mdp > .subtitle { margin: 0 0 16px; }</style>
</head>
<body>
    <?php $sectionActive = 'profil'; require __DIR__ . '/../partials/header.php'; ?>

    <main class="page-shell">
        <section class="page-heading">
            <div>
                <p class="eyebrow"><?= t('profil.sur_titre') ?></p>
                <h1><?= t('profil.titre') ?></h1>
                <p class="subtitle"><?= t('profil.role') ?> <strong><?= htmlspecialchars($role) ?></strong> <?= t('profil.role_note') ?></p>
            </div>
        </section>

        <?php if ($message): ?>
            <div class="flash-message" role="status"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form class="panel client-form" action="/profil" method="post">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($jetonCsrf) ?>">

            <div class="form-field">
                <label for="nom_complet"><?= t('profil.nom') ?> <span>*</span></label>
                <input id="nom_complet" name="nom_complet" type="text" maxlength="100" required
                    value="<?= htmlspecialchars($nom) ?>"
                    aria-invalid="<?= isset($erreurs['nom']) ? 'true' : 'false' ?>">
                <?php if (isset($erreurs['nom'])): ?>
                    <span class="field-error"><?= htmlspecialchars($erreurs['nom']) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-field">
                <label for="email"><?= t('profil.email') ?> <span>*</span></label>
                <input id="email" name="email" type="email" maxlength="254" required
                    value="<?= htmlspecialchars($email) ?>"
                    aria-invalid="<?= isset($erreurs['email']) ? 'true' : 'false' ?>" aria-describedby="email-aide">
                <span class="field-hint" id="email-aide"><?= t('profil.email_aide') ?></span>
                <?php if (isset($erreurs['email'])): ?>
                    <span class="field-error"><?= htmlspecialchars($erreurs['email']) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-actions">
                <button class="primary-link submit-button" type="submit"><?= t('profil.enregistrer') ?></button>
            </div>
        </form>

        <form class="panel client-form profil-mdp" action="/profil/preferences" method="post">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($jetonCsrf) ?>">
            <h2><?= t('prefs.titre') ?></h2>
            <p class="subtitle"><?= t('prefs.aide') ?></p>

            <div class="form-field">
                <label for="langue"><?= t('prefs.langue') ?></label>
                <select id="langue" name="langue" aria-invalid="<?= isset($erreurs['langue']) ? 'true' : 'false' ?>">
                    <?php foreach ($langues as $code => $nomLangue): ?>
                        <option value="<?= $code ?>" lang="<?= $code ?>" <?= $code === $preferences['langue'] ? 'selected' : '' ?>><?= htmlspecialchars($nomLangue) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($erreurs['langue'])): ?>
                    <span class="field-error"><?= htmlspecialchars($erreurs['langue']) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-field preference-case">
                <input id="notifications" name="notifications" type="checkbox" value="1" <?= $preferences['notifications'] ? 'checked' : '' ?>>
                <label for="notifications"><?= t('prefs.notifications') ?></label>
            </div>

            <div class="form-actions">
                <button class="primary-link submit-button" type="submit"><?= t('prefs.bouton') ?></button>
            </div>
        </form>

        <form class="panel client-form profil-mdp" action="/profil/mot-de-passe" method="post">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($jetonCsrf) ?>">
            <h2><?= t('mdp.titre') ?></h2>

            <?php foreach ([
                'ancien' => ['ancien_mot_de_passe', 'mdp.ancien', 'current-password'],
                'nouveau' => ['nouveau_mot_de_passe', 'mdp.nouveau', 'new-password'],
                'confirmation' => ['confirmation', 'mdp.confirmation', 'new-password'],
            ] as $cle => [$nomChamp, $texte, $auto]): ?>
                <div class="form-field">
                    <label for="<?= $nomChamp ?>"><?= t($texte) ?> <span>*</span></label>
                    <input id="<?= $nomChamp ?>" name="<?= $nomChamp ?>" type="password" required autocomplete="<?= $auto ?>"
                        aria-invalid="<?= isset($erreurs[$cle]) ? 'true' : 'false' ?>">
                    <?php if (isset($erreurs[$cle])): ?>
                        <span class="field-error"><?= htmlspecialchars($erreurs[$cle]) ?></span>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

            <div class="form-actions">
                <button class="primary-link submit-button" type="submit"><?= t('mdp.bouton') ?></button>
            </div>
        </form>
    </main>
</body>
</html>

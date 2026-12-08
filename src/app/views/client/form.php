<?php
$creation = $mode === 'creation';
$titre = $creation ? 'Nouveau client' : 'Modifier le client';
$action = $creation ? '/clients/nouveau' : '/clients/' . (int) $idClient . '/modifier';
$retour = $creation ? '/clients' : '/clients/' . (int) $idClient;
$echapper = static fn (string $valeur): string => htmlspecialchars($valeur, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $echapper($titre) ?> - Gargote</title>
    <link rel="stylesheet" href="/css/clients.css">
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="/" aria-label="Gargote, accueil">
                <span class="brand-mark" aria-hidden="true">G</span>
                <span>Gargote</span>
            </a>
            <nav aria-label="Navigation principale">
                <a class="nav-link active" href="/clients" aria-current="page">Clients</a>
            </nav>
            <span class="header-context">Gestion</span>
        </div>
    </header>

    <main class="page-shell">
        <div class="breadcrumbs" aria-label="Fil d’Ariane">
            <a href="/">Accueil</a>
            <span aria-hidden="true">/</span>
            <a href="/clients">Clients</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page"><?= $echapper($titre) ?></span>
        </div>

        <section class="page-heading" aria-labelledby="page-title">
            <div>
                <p class="eyebrow">ESPACE DE GESTION</p>
                <h1 id="page-title"><?= $echapper($titre) ?></h1>
                <p class="subtitle">Renseignez les coordonnées du client.</p>
            </div>
        </section>

        <?php if ($modeDemo): ?>
            <div class="demo-notice" role="status">
                <span class="notice-icon" aria-hidden="true">i</span>
                <p><strong>Mode démonstration</strong> — les changements sont conservés dans cette session de navigateur.</p>
            </div>
        <?php endif; ?>

        <?php if ($erreurs !== []): ?>
            <div class="form-errors" role="alert" aria-labelledby="error-title">
                <h2 id="error-title">Le formulaire contient des erreurs</h2>
                <ul>
                    <?php foreach ($erreurs as $erreur): ?>
                        <li><?= $echapper($erreur) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form class="panel client-form" action="<?= $echapper($action) ?>" method="post">
            <input type="hidden" name="_csrf" value="<?= $echapper($jetonCsrf) ?>">
            <div class="form-field">
                <label for="nom">Nom complet <span aria-hidden="true">*</span></label>
                <input
                    id="nom"
                    name="nom"
                    type="text"
                    autocomplete="name"
                    maxlength="100"
                    value="<?= $echapper((string) ($client['nom'] ?? '')) ?>"
                    required
                    aria-invalid="<?= isset($erreurs['nom']) ? 'true' : 'false' ?>"
                    <?= isset($erreurs['nom']) ? 'aria-describedby="nom-error"' : '' ?>
                >
                <?php if (isset($erreurs['nom'])): ?>
                    <span class="field-error" id="nom-error"><?= $echapper($erreurs['nom']) ?></span>
                <?php else: ?>
                    <span class="field-hint">100 caractères maximum.</span>
                <?php endif; ?>
            </div>

            <div class="form-field">
                <label for="e_mail">Adresse e-mail</label>
                <input
                    id="e_mail"
                    name="e_mail"
                    type="email"
                    autocomplete="email"
                    maxlength="254"
                    value="<?= $echapper((string) ($client['e_mail'] ?? '')) ?>"
                    aria-invalid="<?= isset($erreurs['e_mail']) ? 'true' : 'false' ?>"
                    <?= isset($erreurs['e_mail']) ? 'aria-describedby="e-mail-error"' : '' ?>
                >
                <?php if (isset($erreurs['e_mail'])): ?>
                    <span class="field-error" id="e-mail-error"><?= $echapper($erreurs['e_mail']) ?></span>
                <?php else: ?>
                    <span class="field-hint">Facultative.</span>
                <?php endif; ?>
            </div>

            <div class="form-field">
                <label for="num_tel">Numéro de téléphone</label>
                <input
                    id="num_tel"
                    name="num_tel"
                    type="tel"
                    autocomplete="tel"
                    maxlength="30"
                    value="<?= $echapper((string) ($client['num_tel'] ?? '')) ?>"
                    aria-invalid="<?= isset($erreurs['num_tel']) ? 'true' : 'false' ?>"
                    <?= isset($erreurs['num_tel']) ? 'aria-describedby="telephone-error"' : '' ?>
                >
                <?php if (isset($erreurs['num_tel'])): ?>
                    <span class="field-error" id="telephone-error"><?= $echapper($erreurs['num_tel']) ?></span>
                <?php else: ?>
                    <span class="field-hint">Facultatif. Les chiffres, espaces et signes + ( ) - sont acceptés.</span>
                <?php endif; ?>
            </div>

            <div class="form-actions">
                <a class="back-link" href="<?= $echapper($retour) ?>">Annuler</a>
                <button class="primary-link submit-button" type="submit"><?= $creation ? 'Créer le client' : 'Enregistrer les modifications' ?></button>
            </div>
        </form>

        <footer class="page-footer">Gargote <span aria-hidden="true">·</span> Gestion de la clientèle</footer>
    </main>
</body>
</html>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vérification de l'adresse e-mail</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<?php
$sectionActive = '';
require __DIR__ . '/../partials/header.php';
?>

<main class="container">
    <section class="panel">

        <h1>Vérification de votre adresse e-mail</h1>

        <?php if (!empty($erreur)): ?>
            <p class="error-message">
                <?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <?php if (!empty($succes)): ?>
            <p class="success-message">
                Opération effectuée. Consultez votre boîte e-mail simulée
                pour retrouver le lien correspondant.
            </p>
        <?php else: ?>
            <p>
                Votre adresse e-mail doit être confirmée avant de pouvoir
                accéder aux fonctionnalités de Gargote.
            </p>

            <form method="post" action="/verification/renvoyer">
                <input
                    type="hidden"
                    name="_csrf"
                    value="<?= htmlspecialchars($jetonCsrf, ENT_QUOTES, 'UTF-8') ?>"
                >

                <button type="submit">
                    Renvoyer le lien de vérification
                </button>
            </form>
        <?php endif; ?>

        <h2>Changer mon adresse e-mail</h2>

        <form method="post" action="/profil/email">
            <input
                type="hidden"
                name="_csrf"
                value="<?= htmlspecialchars($jetonCsrf, ENT_QUOTES, 'UTF-8') ?>"
            >

            <label for="email">Nouvelle adresse e-mail</label>

            <input
                type="email"
                id="email"
                name="email"
                required
            >

            <button type="submit">
                Confirmer la nouvelle adresse
            </button>
        </form>

    </section>
</main>

</body>
</html>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Gargote</title>
</head>
<body>
    <h1><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></h1>
    <p>Bienvenue dans l'application Gargote.</p>

    <?php if ($utilisateur): ?>
        <p>
            Connecté :
            <?= htmlspecialchars($utilisateur['nom'], ENT_QUOTES, 'UTF-8') ?>
            (<?= htmlspecialchars($utilisateur['role'], ENT_QUOTES, 'UTF-8') ?>)
        </p>
        <p><a href="/espace">Espace utilisateur</a></p>

        <?php if (in_array($utilisateur['role'], ['gestionnaire', 'administrateur'], true)): ?>
            <p><a href="/gestion">Espace gestionnaire</a></p>
        <?php endif; ?>

        <?php if ($utilisateur['role'] === 'administrateur'): ?>
            <p><a href="/administration">Administration</a></p>
        <?php endif; ?>

        <form method="post" action="/deconnexion">
            <button type="submit">Se déconnecter</button>
        </form>
    <?php else: ?>
        <p><a href="/connexion">Se connecter</a></p>
        <p><a href="/inscription">Créer un compte</a></p>
    <?php endif; ?>
</body>
</html>

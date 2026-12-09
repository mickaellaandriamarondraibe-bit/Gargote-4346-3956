<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Gargote</title>
</head>
<body>
    <main>
        <h1>Connexion</h1>

        <?php if ($erreur): ?>
            <p><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form method="post" action="/connexion">
            <label for="email">Adresse e-mail</label>
            <input id="email" name="email" type="email" required
                value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>">

            <label for="mot_de_passe">Mot de passe</label>
            <input id="mot_de_passe" name="mot_de_passe" type="password" required>

            <button type="submit">Se connecter</button>
        </form>

        <p><a href="/inscription">Créer un compte</a></p>
    </main>
</body>
</html>

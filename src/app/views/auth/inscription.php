<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Gargote</title>
</head>
<body>
    <main>
        <h1>Créer un compte</h1>

        <?php if ($succes): ?>
            <p>Votre compte a été créé avec succès.</p>
        <?php endif; ?>

        <?php foreach ($erreurs as $erreur): ?>
            <p><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endforeach; ?>

        <form method="post" action="/inscription">
            <div>
                <label for="nom_complet">Nom complet</label>
                <input
                    id="nom_complet"
                    name="nom_complet"
                    type="text"
                    minlength="2"
                    required
                    autocomplete="name"
                    value="<?= htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') ?>"
                >
            </div>

            <div>
                <label for="email">Adresse e-mail</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    required
                    autocomplete="email"
                    value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                >
            </div>

            <div>
                <label for="mot_de_passe">Mot de passe</label>
                <input
                    id="mot_de_passe"
                    name="mot_de_passe"
                    type="password"
                    minlength="8"
                    required
                    autocomplete="new-password"
                >
            </div>

            <div>
                <label for="confirmation_mot_de_passe">
                    Confirmer le mot de passe
                </label>
                <input
                    id="confirmation_mot_de_passe"
                    name="confirmation_mot_de_passe"
                    type="password"
                    minlength="8"
                    required
                    autocomplete="new-password"
                >
            </div>

            <button type="submit">Créer mon compte</button>
        </form>

        <p><a href="/">Retour à l'accueil</a></p>
    </main>
</body>
</html>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Comptes et rôles - Gargote</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
<?php $sectionActive = 'admin'; require __DIR__ . '/../partials/header.php'; ?>
<main class="page-shell">
    <div class="breadcrumbs" aria-label="Fil d’Ariane">
        <a href="/">Accueil</a> / <span aria-current="page">Comptes et rôles</span>
    </div>
    <section class="page-heading">
        <div>
            <p class="eyebrow">ADMINISTRATION</p>
            <h1>Comptes et rôles</h1>
            <p class="subtitle">Chaque changement de rôle est écrit dans le journal.</p>
        </div>
        <div class="heading-actions"><a class="back-link" href="/admin/journal">Voir le journal</a></div>
    </section>

    <?php if ($message): ?>
        <div class="flash-message" role="status"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <section class="panel">
        <div class="table-scroll">
            <table>
                <thead><tr><th>Nom</th><th>E-mail</th><th>Rôle</th></tr></thead>
                <tbody>
                <?php foreach ($utilisateurs as $u): ?>
                    <tr>
                        <td><?= htmlspecialchars($u['nom_complet']) ?></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td>
                            <form class="role-form" method="post" action="/admin/utilisateurs/<?= (int) $u['id_utilisateur'] ?>/role">
                                <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">
                                <select name="id_role" aria-label="Rôle de <?= htmlspecialchars($u['nom_complet']) ?>">
                                    <?php foreach ($roles as $r): ?>
                                        <option value="<?= (int) $r['id_role'] ?>" <?= $r['id_role'] === $u['id_role'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($r['nom']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <button class="back-link" type="submit">Changer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
</body>
</html>

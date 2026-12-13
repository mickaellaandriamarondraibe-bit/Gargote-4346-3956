<?php
$utilisateurCourant = $_SESSION['utilisateur'] ?? null;
$sectionActive = $sectionActive ?? '';
$classeActive = static fn(string $section): string => $sectionActive === $section ? ' active' : '';
?>
<header class="site-header">
    <div class="header-inner">
        <a class="brand" href="/" aria-label="Gargote, accueil">
            <span class="brand-mark" aria-hidden="true">G</span>
            <span>Gargote Snack</span>
        </a>
        <nav class="header-nav" aria-label="Navigation principale">
            <a class="nav-link<?= $classeActive('accueil') ?>" href="/">Accueil</a>
            <?php if ($utilisateurCourant): ?>
                <a class="nav-link<?= $classeActive('clients') ?>" href="/clients">Clients</a>
                <a class="nav-link<?= $classeActive('commandes') ?>" href="/commandes">Commandes</a>
                <?php if (in_array($utilisateurCourant['role'], ['gestionnaire', 'administrateur'])): ?>
                    <a class="nav-link<?= $classeActive('tableau-de-bord') ?>" href="/tableau-de-bord">Tableau de bord</a>
                <?php endif; ?>
                <a class="nav-link<?= $classeActive('produits') ?>" href="/produits">
                    Produits
                </a>
                <?php if ($utilisateurCourant['role'] === 'administrateur'): ?>
                    <a class="nav-link<?= $classeActive('admin') ?>" href="/admin/journal">Administration</a>
                <?php endif; ?>
                <a class="nav-link<?= $classeActive('profil') ?>" href="/profil">Mon profil</a>
                <form class="nav-logout-form" method="post" action="/deconnexion">
                    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
                    <button class="nav-link nav-button" type="submit">Déconnexion</button>
                </form>
            <?php else: ?>
                <a class="nav-link<?= $classeActive('connexion') ?>" href="/connexion">Connexion</a>
                <a class="nav-link<?= $classeActive('inscription') ?>" href="/inscription">Inscription</a>
            <?php endif; ?>
        </nav>
        <span class="header-context">
            <?= $utilisateurCourant
                ? htmlspecialchars((string) $utilisateurCourant['nom'], ENT_QUOTES, 'UTF-8')
                : 'Cuisine de rue · Depuis 2026' ?>
        </span>
    </div>
</header>
<script src="/js/formulaires.js" defer></script>
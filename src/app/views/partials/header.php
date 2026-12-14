<?php
$utilisateurCourant = $_SESSION['utilisateur'] ?? null;
$sectionActive = $sectionActive ?? '';
$classeActive = static fn(string $section): string => $sectionActive === $section ? ' active' : '';
$notifications = Notifications::pourUtilisateurCourant();
$emailSimule = class_exists('EmailSimulator') ? EmailSimulator::prendreDernier() : null;
?>
<header class="site-header">
    <div class="header-inner">
        <a class="brand" href="/" aria-label="Gargote, <?= t('menu.accueil') ?>">
            <span class="brand-mark" aria-hidden="true">G</span>
            <span>Gargote Snack</span>
        </a>
        <nav class="header-nav" aria-label="<?= t('menu.navigation') ?>">
            <a class="nav-link<?= $classeActive('accueil') ?>" href="/"><?= t('menu.accueil') ?></a>
            <?php if ($utilisateurCourant): ?>
                <a class="nav-link<?= $classeActive('clients') ?>" href="/clients"><?= t('menu.clients') ?></a>
                <a class="nav-link<?= $classeActive('commandes') ?>" href="/commandes"><?= t('menu.commandes') ?></a>
                <?php if (in_array($utilisateurCourant['role'], ['gestionnaire', 'administrateur'])): ?>
                    <a class="nav-link<?= $classeActive('tableau-de-bord') ?>" href="/tableau-de-bord"><?= t('menu.tableau_de_bord') ?></a>
                <?php endif; ?>
                <a class="nav-link<?= $classeActive('produits') ?>" href="/produits">
                    <?= t('menu.produits') ?>
                </a>
                <?php if ($utilisateurCourant['role'] === 'administrateur'): ?>
                    <a class="nav-link<?= $classeActive('admin') ?>" href="/admin/journal"><?= t('menu.administration') ?></a>
                <?php endif; ?>
                <a class="nav-link<?= $classeActive('profil') ?>" href="/profil"><?= t('menu.profil') ?></a>
                <form class="nav-logout-form" method="post" action="/deconnexion">
                    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
                    <button class="nav-link nav-button" type="submit"><?= t('menu.deconnexion') ?></button>
                </form>
            <?php else: ?>
                <a class="nav-link<?= $classeActive('connexion') ?>" href="/connexion"><?= t('menu.connexion') ?></a>
                <a class="nav-link<?= $classeActive('inscription') ?>" href="/inscription"><?= t('menu.inscription') ?></a>
            <?php endif; ?>
        </nav>
        <span class="header-context">
            <?= $utilisateurCourant
                ? htmlspecialchars((string) $utilisateurCourant['nom'], ENT_QUOTES, 'UTF-8')
                : t('menu.contexte') ?>
        </span>
    </div>
</header>
<?php if ($notifications): ?>
    <section class="notifications" aria-label="<?= t('notif.titre') ?>" role="status">
        <?php foreach ($notifications as [$icone, $texte, $lien]): ?>
            <p class="notification">
                <span aria-hidden="true"><?= $icone ?></span>
                <?= htmlspecialchars($texte, ENT_QUOTES, 'UTF-8') ?>
                <a href="<?= htmlspecialchars($lien, ENT_QUOTES, 'UTF-8') ?>"><?= t('notif.voir') ?> →</a>
            </p>
        <?php endforeach; ?>
    </section>
<?php endif; ?>
<?php if ($emailSimule): ?>
    <section class="boite-email" aria-labelledby="boite-email-titre">
        <h2 id="boite-email-titre"><span aria-hidden="true">📬</span> Boîte e-mail simulée <small>(démonstration en local)</small></h2>
        <p>
            À : <strong><?= htmlspecialchars($emailSimule['destinataire'], ENT_QUOTES, 'UTF-8') ?></strong><br>
            Sujet : <?= htmlspecialchars($emailSimule['sujet'], ENT_QUOTES, 'UTF-8') ?>
        </p>
        <a class="primary-link" href="<?= htmlspecialchars($emailSimule['lien'], ENT_QUOTES, 'UTF-8') ?>">Ouvrir le lien reçu</a>
        <p class="boite-email-note">Aucun e-mail réel n'est envoyé. Cet encadré n'apparaît que sur la machine qui fait tourner l'application.</p>
    </section>
<?php endif; ?>
<script src="/js/formulaires.js" defer></script>

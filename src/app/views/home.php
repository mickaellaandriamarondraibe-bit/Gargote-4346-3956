<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Gargote</title>
    <link rel="stylesheet" href="/css/app.css">
    <script src="/js/food-carousel.js" defer></script>
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="/" aria-label="Gargote, accueil">
                <span class="brand-mark" aria-hidden="true">G</span>
                <span>Gargote Snack</span>
            </a>
            <nav class="header-nav" aria-label="Navigation principale">
                <a class="nav-link" href="/clients">Clients</a>
                <?php if ($utilisateur): ?>
                    <a class="nav-link" href="/espace">Mon espace</a>
                    <?php if (in_array($utilisateur['role'], ['gestionnaire', 'administrateur'], true)): ?>
                        <a class="nav-link" href="/gestion">Gestion</a>
                    <?php endif; ?>
                    <?php if ($utilisateur['role'] === 'administrateur'): ?>
                        <a class="nav-link" href="/administration">Administration</a>
                    <?php endif; ?>
                    <form class="nav-logout-form" method="post" action="/deconnexion">
                        <button class="nav-link nav-button" type="submit">Déconnexion</button>
                    </form>
                <?php else: ?>
                    <a class="nav-link" href="/connexion">Connexion</a>
                    <a class="nav-link" href="/inscription">Inscription</a>
                <?php endif; ?>
            </nav>
            <span class="header-context">
                <?php if ($utilisateur): ?>
                    <?= htmlspecialchars($utilisateur['nom'], ENT_QUOTES, 'UTF-8') ?>
                <?php else: ?>
                    Cuisine de rue · Depuis 2026
                <?php endif; ?>
            </span>
        </div>
    </header>

    <main class="page-shell">
        <section class="home-hero" aria-labelledby="home-title">
            <div class="hero-copy">
                <p class="eyebrow">LE GOÛT AUTHENTIQUE DE LA RUE</p>
                <p class="hello-label">
                    <?php if ($utilisateur): ?>
                        Bienvenue <?= htmlspecialchars($utilisateur['nom'], ENT_QUOTES, 'UTF-8') ?>
                    <?php else: ?>
                        <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
                    <?php endif; ?>
                </p>
                <h1 id="home-title">Le bon goût<br>se respecte.</h1>
                <p class="hero-description">Bienvenue dans l’espace de gestion de Gargote Snack. Retrouvez ici les outils pour accueillir et servir notre clientèle.</p>
                <?php if ($utilisateur): ?>
                    <a class="primary-link hero-button" href="/clients">Gérer les clients <span aria-hidden="true">→</span></a>
                <?php else: ?>
                    <a class="primary-link hero-button" href="/connexion">Se connecter <span aria-hidden="true">→</span></a>
                <?php endif; ?>
            </div>
            <div class="hero-stamp" aria-hidden="true">
                <span class="stamp-rays">✦</span>
                <span class="stamp-main">GARGOTE</span>
                <span class="stamp-sub">BON & GÉNÉREUX</span>
                <span class="stamp-rays">✦</span>
            </div>
        </section>

        <section class="food-section" aria-labelledby="food-title">
            <div class="food-section-heading">
                <div>
                    <p class="eyebrow">À DÉCOUVRIR</p>
                    <h2 id="food-title">Les envies du moment</h2>
                    <p class="food-intro">Fais défiler nos gourmandises et choisis ta prochaine pause.</p>
                </div>
                <div class="food-controls" role="group" aria-label="Commandes du carrousel">
                    <button class="carousel-button" type="button" data-carousel-direction="-1" aria-label="Faire défiler vers la gauche" aria-controls="food-track">←</button>
                    <button class="carousel-button" type="button" data-carousel-direction="1" aria-label="Faire défiler vers la droite" aria-controls="food-track">→</button>
                </div>
            </div>

            <div class="food-track" id="food-track" tabindex="0" role="region" aria-label="Spécialités de Gargote Snack, galerie défilante">
                <article class="food-card">
                    <div class="food-art food-art-1" aria-hidden="true"></div>
                    <div class="food-card-copy"><span class="food-tag">LE COIN GOURMAND</span><h3>Burger maison</h3><p>Un vrai régal à chaque bouchée.</p></div>
                </article>
                <article class="food-card">
                    <div class="food-art food-art-2" aria-hidden="true"></div>
                    <div class="food-card-copy"><span class="food-tag">GARGOTE SNACK</span><h3>Panier croustillant</h3><p>Samoussas et frites à partager.</p></div>
                </article>
                <article class="food-card">
                    <div class="food-art food-art-3" aria-hidden="true"></div>
                    <div class="food-card-copy"><span class="food-tag">BROCHETTES</span><h3>Brochettes de la rue</h3><p>Grillées et pleines de saveur.</p></div>
                </article>
                <article class="food-card">
                    <div class="food-art food-art-4" aria-hidden="true"></div>
                    <div class="food-card-copy"><span class="food-tag">LE SUB</span><h3>Sandwich généreux</h3><p>Une pause qui cale et qui régale.</p></div>
                </article>
                <article class="food-card">
                    <div class="food-art food-art-5" aria-hidden="true"></div>
                    <div class="food-card-copy"><span class="food-tag">SPÉCIAL LUNCH</span><h3>Nouilles sautées</h3><p>Le plat qui met tout le monde d’accord.</p></div>
                </article>
                <article class="food-card">
                    <div class="food-art food-art-6" aria-hidden="true"></div>
                    <div class="food-card-copy"><span class="food-tag">LIVRAISON</span><h3>À ta porte</h3><p>Retrouve Gargote où tu veux.</p></div>
                </article>
                <article class="food-card">
                    <div class="food-art food-art-7" aria-hidden="true"></div>
                    <div class="food-card-copy"><span class="food-tag">POULET CROUSTILLANT</span><h3>Poulet doré</h3><p>Croustillant dehors, tendre dedans.</p></div>
                </article>
                <article class="food-card">
                    <div class="food-art food-art-8" aria-hidden="true"></div>
                    <div class="food-card-copy"><span class="food-tag">EN CAS</span><h3>Petites bouchées</h3><p>À picorer à toute heure.</p></div>
                </article>
                <article class="food-card">
                    <div class="food-art food-art-9" aria-hidden="true"></div>
                    <div class="food-card-copy"><span class="food-tag">COMBO MIDI</span><h3>Le combo du midi</h3><p>Le bon plan pour ta pause déjeuner.</p></div>
                </article>
            </div>
            <p class="carousel-hint">Tu peux aussi faire défiler les cartes au doigt ou avec les flèches du clavier.</p>
        </section>

        <footer class="page-footer">Gargote Snack <span aria-hidden="true">·</span> Le goût authentique de la rue</footer>
    </main>
</body>
</html>

<?php
// Lignes à afficher : celles déjà saisies (après une erreur), sinon une seule ligne vide.
$produitsSaisis = array_values((array) ($_POST['produits'] ?? ['']));
$quantitesSaisies = array_values((array) ($_POST['quantites'] ?? ['1']));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle commande - Gargote</title>
    <link rel="stylesheet" href="/css/app.css">
    <link rel="stylesheet" href="/css/commandes.css">
</head>
<body>
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main class="page-shell">
        <section class="page-heading">
            <div>
                <p class="eyebrow">ESPACE DE GESTION</p>
                <h1>Nouvelle commande</h1>
                <p class="subtitle">Choisissez le client puis ajoutez les produits.</p>
            </div>
        </section>

        <?php if ($message): ?>
            <div class="flash-message" role="status"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <?php if ($erreurs): ?>
            <div class="form-errors" role="alert">
                <ul>
                    <?php foreach ($erreurs as $erreur): ?>
                        <li><?= htmlspecialchars($erreur) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form class="panel client-form commande-form" action="/commandes/nouvelle" method="post">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($jetonCsrf) ?>">

            <div class="form-field">
                <label for="id_client">Client <span>*</span></label>
                <select id="id_client" name="id_client" required>
                    <option value="">Choisir un client</option>
                    <?php foreach ($clients as $client): ?>
                        <option value="<?= $client['id_client'] ?>" <?= ($_POST['id_client'] ?? '') == $client['id_client'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($client['nom_complet']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="lignes-entete">
                <span>Produit</span>
                <span>Quantité</span>
            </div>

            <div id="lignes">
                <?php foreach ($produitsSaisis as $i => $idProduitSaisi): ?>
                    <div class="ligne-commande">
                        <select name="produits[]" aria-label="Produit">
                            <option value="">Choisir un produit</option>
                            <?php foreach ($produits as $produit): ?>
                                <option value="<?= $produit['id_produit'] ?>" <?= $idProduitSaisi == $produit['id_produit'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($produit['nom']) ?> — <?= number_format($produit['prix'], 0, ',', ' ') ?> Ar
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <input type="number" name="quantites[]" min="1" max="99" aria-label="Quantité"
                            value="<?= htmlspecialchars($quantitesSaisies[$i] ?? '1') ?>">
                        <button type="button" class="bouton-retirer" aria-label="Retirer cette ligne">×</button>
                    </div>
                <?php endforeach; ?>
            </div>

            <button type="button" id="ajouter-ligne" class="bouton-ajouter">+ Ajouter un produit</button>

            <div class="form-actions">
                <a class="back-link" href="/">Annuler</a>
                <button class="primary-link submit-button" type="submit">Créer la commande</button>
            </div>
        </form>
    </main>

    <script>
        const lignes = document.getElementById('lignes');

        // « + » : copie la première ligne, vidée.
        document.getElementById('ajouter-ligne').addEventListener('click', () => {
            const nouvelle = lignes.firstElementChild.cloneNode(true);
            nouvelle.querySelector('select').value = '';
            nouvelle.querySelector('input').value = 1;
            lignes.appendChild(nouvelle);
        });

        // « × » : retire la ligne (on garde toujours au moins une ligne).
        lignes.addEventListener('click', (evenement) => {
            if (evenement.target.classList.contains('bouton-retirer') && lignes.children.length > 1) {
                evenement.target.parentElement.remove();
            }
        });
    </script>
</body>
</html>

<?php
// $infos = null pour une nouvelle commande, sinon la commande à modifier.
$titre = $infos ? 'Commande n° ' . $infos['id_commande'] : 'Nouvelle commande';
$action = $infos ? '/commandes/' . $infos['id_commande'] . '/modifier' : '/commandes/nouvelle';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titre ?> - Gargote</title>
    <link rel="stylesheet" href="/css/app.css">
    <link rel="stylesheet" href="/css/commandes.css">
</head>
<body>
    <?php $sectionActive = 'commandes'; require __DIR__ . '/../partials/header.php'; ?>

    <main class="page-shell">
        <div class="breadcrumbs" aria-label="Fil d’Ariane">
            <a href="/">Accueil</a>
            <span aria-hidden="true">/</span>
            <a href="/commandes">Commandes</a>
            <span aria-hidden="true">/</span>
            <?php if ($infos): ?>
                <a href="/commandes/<?= (int) $infos['id_commande'] ?>">Commande n° <?= (int) $infos['id_commande'] ?></a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Modifier</span>
            <?php else: ?>
                <span aria-current="page">Nouvelle commande</span>
            <?php endif; ?>
        </div>

        <section class="page-heading">
            <div>
                <p class="eyebrow">ESPACE DE GESTION</p>
                <h1><?= $titre ?></h1>
                <p class="subtitle"><?= $infos ? 'Modifiez les produits de la commande.' : 'Choisissez le client puis ajoutez les produits.' ?></p>
            </div>
        </section>

        <?php if ($message): ?>
            <div class="flash-message" role="status"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <?php if ($erreurs): ?>
            <div class="form-errors" role="alert">Le formulaire contient des erreurs : corrigez les champs en rouge.</div>
        <?php endif; ?>

        <form class="panel client-form commande-form" action="<?= $action ?>" method="post">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($jetonCsrf) ?>">
            <?php if (!$infos): ?><?= EnvoiUnique::champ() ?><?php endif; ?>

            <?php if ($infos): ?>
                <p class="commande-infos">
                    Client : <strong><?= htmlspecialchars($infos['client']) ?></strong>
                    · Total : <strong><?= number_format($infos['montant_total'], 0, ',', ' ') ?> Ar</strong>
                </p>
            <?php else: ?>
            <div class="form-field">
                <label for="id_client">Client <span>*</span></label>
                <select id="id_client" name="id_client" required aria-invalid="<?= isset($erreurs['client']) ? 'true' : 'false' ?>">
                    <option value="">Choisir un client</option>
                    <?php foreach ($clients as $client): ?>
                        <option value="<?= $client['id_client'] ?>" <?= ($_POST['id_client'] ?? '') == $client['id_client'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($client['nom_complet']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($erreurs['client'])): ?>
                    <span class="field-error"><?= $erreurs['client'] ?></span>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <div class="lignes-entete">
                <span>Produit</span>
                <span>Quantité</span>
            </div>

            <div id="lignes">
                <?php foreach ($lignes as $i => [$idProduitSaisi, $quantiteSaisie]): ?>
                    <div class="ligne-commande<?= isset($erreurs['ligne_' . $i]) ? ' ligne-erreur' : '' ?>">
                        <select name="produits[]" aria-label="Produit">
                            <option value="">Choisir un produit</option>
                            <?php foreach ($produits as $produit): ?>
                                <option value="<?= $produit['id_produit'] ?>" <?= $idProduitSaisi == $produit['id_produit'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($produit['nom']) ?> — <?= number_format($produit['prix'], 0, ',', ' ') ?> Ar
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <input type="number" name="quantites[]" min="1" max="99" aria-label="Quantité"
                            value="<?= htmlspecialchars((string) $quantiteSaisie) ?>">
                        <button type="button" class="bouton-retirer" aria-label="Retirer cette ligne">×</button>
                        <?php if (isset($erreurs['ligne_' . $i])): ?>
                            <span class="field-error"><?= $erreurs['ligne_' . $i] ?></span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if (isset($erreurs['lignes'])): ?>
                <span class="field-error"><?= $erreurs['lignes'] ?></span>
            <?php endif; ?>

            <button type="button" id="ajouter-ligne" class="bouton-ajouter">+ Ajouter un produit</button>

            <div class="form-actions">
                <a class="back-link" href="<?= $infos ? "/commandes/" . $infos["id_commande"] : "/commandes" ?>">Annuler</a>
                <button class="primary-link submit-button" type="submit"><?= $infos ? 'Enregistrer' : 'Créer la commande' ?></button>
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
            nouvelle.classList.remove('ligne-erreur');
            nouvelle.querySelector('.field-error')?.remove();
            lignes.appendChild(nouvelle);
        });

        // « × » : retire la ligne (on garde toujours au moins une ligne).
        lignes.addEventListener('click', (evenement) => {
            if (evenement.target.classList.contains('bouton-retirer') && lignes.children.length > 1) {
                evenement.target.parentElement.remove();
            }
        });

        // Double envoi : géré pour tous les formulaires par /js/formulaires.js.
    </script>
</body>
</html>

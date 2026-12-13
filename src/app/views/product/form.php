<?php
$creation = $mode === 'creation';

$titre = $creation ? 'Nouveau produit' : 'Modifier le produit';

$action = $creation
    ? '/produits/nouveau'
    : '/produits/' . (int) $idProduit . '/modifier';

$retour = $creation
    ? '/produits'
    : '/produits/' . (int) $idProduit;

$echapper = static fn ($valeur): string =>
    htmlspecialchars((string) ($valeur ?? ''), ENT_QUOTES, 'UTF-8');
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $echapper($titre) ?> - Gargote</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>

    <?php $sectionActive = 'produits'; require __DIR__ . '/../partials/header.php'; ?>

    <main class="page-shell">

        <div class="breadcrumbs" aria-label="Fil d’Ariane">
            <a href="/">Accueil</a>
            <span aria-hidden="true">/</span>
            <a href="/produits">Produits</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page"><?= $echapper($titre) ?></span>
        </div>

        <section class="page-heading" aria-labelledby="page-title">
            <div>
                <p class="eyebrow">ESPACE DE GESTION</p>
                <h1 id="page-title"><?= $echapper($titre) ?></h1>
                <p class="subtitle">
                    Renseignez les informations du produit.
                </p>
            </div>
        </section>

        <?php if ($erreurs !== []): ?>
            <div class="form-errors" role="alert" aria-labelledby="error-title">
                <h2 id="error-title">Le formulaire contient des erreurs</h2>

                <ul>
                    <?php foreach ($erreurs as $erreur): ?>
                        <li><?= $echapper($erreur) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form class="panel client-form"
              action="<?= $echapper($action) ?>"
              method="post">

            <input type="hidden"
                   name="_csrf"
                   value="<?= $echapper($jetonCsrf) ?>">
            <?php if ($creation): ?><?= EnvoiUnique::champ() ?><?php endif; ?>

            <div class="form-field">
                <label for="nom">
                    Nom du produit <span aria-hidden="true">*</span>
                </label>

                <input
                    id="nom"
                    name="nom"
                    type="text"
                    maxlength="150"
                    value="<?= $echapper($produit['nom'] ?? '') ?>"
                    required
                    aria-invalid="<?= isset($erreurs['nom']) ? 'true' : 'false' ?>"
                >

                <?php if (isset($erreurs['nom'])): ?>
                    <span class="field-error">
                        <?= $echapper($erreurs['nom']) ?>
                    </span>
                <?php else: ?>
                    <span class="field-hint">
                        150 caractères maximum.
                    </span>
                <?php endif; ?>
            </div>

            <div class="form-field">
                <label for="id_categorie">
                    Catégorie <span aria-hidden="true">*</span>
                </label>

                <select
                    id="id_categorie"
                    name="id_categorie"
                    required
                    aria-invalid="<?= isset($erreurs['id_categorie']) ? 'true' : 'false' ?>"
                >
                    <option value="">-- Sélectionnez une catégorie --</option>

                    <?php foreach ($categories as $categorie): ?>
                        <option
                            value="<?= (int) $categorie['id_categorie'] ?>"
                            <?= (string) ($produit['id_categorie'] ?? '')
                                === (string) $categorie['id_categorie']
                                ? 'selected'
                                : '' ?>
                        >
                            <?= $echapper($categorie['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <?php if (isset($erreurs['id_categorie'])): ?>
                    <span class="field-error">
                        <?= $echapper($erreurs['id_categorie']) ?>
                    </span>
                <?php else: ?>
                    <span class="field-hint">
                        Sélectionnez la catégorie à laquelle appartient ce produit.
                    </span>
                <?php endif; ?>
            </div>

            <div class="form-field">
                <label for="description">Description</label>

                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    maxlength="1000"
                ><?= $echapper($produit['description'] ?? '') ?></textarea>

                <?php if (isset($erreurs['description'])): ?>
                    <span class="field-error">
                        <?= $echapper($erreurs['description']) ?>
                    </span>
                <?php else: ?>
                    <span class="field-hint">
                        Facultative. 1000 caractères maximum.
                    </span>
                <?php endif; ?>
            </div>

            <div class="form-field">
                <label for="prix">
                    Prix de vente (Ar) <span aria-hidden="true">*</span>
                </label>

                <input
                    id="prix"
                    name="prix"
                    type="number"
                    min="0"
                    step="1"
                    value="<?= $echapper($produit['prix'] ?? '') ?>"
                    required
                    aria-invalid="<?= isset($erreurs['prix']) ? 'true' : 'false' ?>"
                >

                <?php if (isset($erreurs['prix'])): ?>
                    <span class="field-error">
                        <?= $echapper($erreurs['prix']) ?>
                    </span>
                <?php else: ?>
                    <span class="field-hint">
                        Prix exprimé en ariary.
                    </span>
                <?php endif; ?>
            </div>

            <div class="form-field">
                <label for="stock">
                    Quantité en stock <span aria-hidden="true">*</span>
                </label>

                <input
                    id="stock"
                    name="stock"
                    type="number"
                    min="0"
                    step="1"
                    value="<?= $echapper($produit['stock'] ?? '') ?>"
                    required
                    aria-invalid="<?= isset($erreurs['stock']) ? 'true' : 'false' ?>"
                >

                <?php if (isset($erreurs['stock'])): ?>
                    <span class="field-error">
                        <?= $echapper($erreurs['stock']) ?>
                    </span>
                <?php else: ?>
                    <span class="field-hint">
                        Quantité entière positive ou nulle.
                    </span>
                <?php endif; ?>
            </div>

            <div class="form-field">
                <label for="disponible">
                    Disponibilité commerciale
                </label>

                <select id="disponible" name="disponible">
                    <option
                        value="1"
                        <?= (int) ($produit['disponible'] ?? 1) === 1
                            ? 'selected'
                            : '' ?>
                    >
                        Disponible
                    </option>

                    <option
                        value="0"
                        <?= (int) ($produit['disponible'] ?? 1) === 0
                            ? 'selected'
                            : '' ?>
                    >
                        Indisponible
                    </option>
                </select>

                <span class="field-hint">
                    Indique si le produit peut actuellement être commercialisé.
                </span>
            </div>

            <div class="form-actions">
                <a class="back-link" href="<?= $echapper($retour) ?>">
                    Annuler
                </a>

                <button class="primary-link submit-button" type="submit">
                    <?= $creation
                        ? 'Créer le produit'
                        : 'Enregistrer les modifications' ?>
                </button>
            </div>

        </form>

        <footer class="page-footer">
            Gargote Snack <span aria-hidden="true">·</span> Gestion des produits
        </footer>

    </main>
</body>
</html>
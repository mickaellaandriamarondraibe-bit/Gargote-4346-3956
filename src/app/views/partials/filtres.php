<?php
$parametres = $filtres + ['tri' => $triActuel, 'ordre' => $ordreActuel];
$urlPage = static fn(int $page): string => '?' . http_build_query($parametres + ['page' => $page]);
$urlTri = static fn(string $colonne): string => '?' . http_build_query($filtres + [
    'tri' => $colonne,
    'ordre' => $triActuel === $colonne && $ordreActuel === 'asc' ? 'desc' : 'asc',
]);
$indicateurTri = static fn(string $colonne): string => $triActuel !== $colonne
    ? '' : ($ordreActuel === 'asc' ? ' ↑' : ' ↓');
$indice = match ($sectionActive) {
    'produits' => 'Produit, description ou catégorie',
    'commandes' => 'Numéro, client ou statut',
    default => 'Nom, e-mail ou téléphone',
};
?>
<form class="liste-filtres" method="get" role="search">
    <input type="hidden" name="tri" value="<?= htmlspecialchars($triActuel) ?>">
    <input type="hidden" name="ordre" value="<?= htmlspecialchars($ordreActuel) ?>">
    <?php if (isset($filtres['stock_max'])): ?>
        <input type="hidden" name="stock_max" value="<?= (int) $filtres['stock_max'] ?>">
        <p class="filtre-actif">Filtre actif : stock de <?= (int) $filtres['stock_max'] ?> ou moins</p>
    <?php endif; ?>
    <?php if (isset($filtres['retard'])): ?>
        <input type="hidden" name="retard" value="<?= (int) $filtres['retard'] ?>">
        <p class="filtre-actif">Filtre actif : commandes non livrées depuis plus de <?= (int) $filtres['retard'] ?> heures</p>
    <?php endif; ?>
    <label>Rechercher
        <input type="search" name="q" placeholder="<?= $indice ?>" value="<?= htmlspecialchars($filtres['q'] ?? '') ?>">
    </label>
    <?php if ($sectionActive === 'produits'): ?>
        <label>Catégorie
            <select name="categorie">
                <option value="">Toutes les catégories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int) $cat['id_categorie'] ?>" <?= ($filtres['categorie'] ?? null) === (int) $cat['id_categorie'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
    <?php elseif ($sectionActive === 'commandes'): ?>
        <label>Statut
            <select name="statut">
                <option value="">Tous les statuts</option>
                <?php foreach ($statuts as $code => $libelle): ?>
                    <option value="<?= $code ?>" <?= ($filtres['statut'] ?? '') === $code ? 'selected' : '' ?>><?= $libelle ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Date de commande
            <input type="date" name="date" value="<?= htmlspecialchars($filtres['date'] ?? '') ?>">
        </label>
    <?php endif; ?>
    <button class="primary-link" type="submit">Appliquer</button>
    <a class="text-action" href="/<?= htmlspecialchars($sectionActive) ?>">Réinitialiser</a>
</form>
<script src="/js/filtres.js" defer></script>

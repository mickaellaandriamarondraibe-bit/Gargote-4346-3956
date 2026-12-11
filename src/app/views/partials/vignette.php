<?php

// Miniature décorative d'un plat, choisie selon la catégorie du produit.
function vignettePlat(string $categorie): string
{
    $images = [
        'Vary sy laoka' => 'plat',
        'Sakafo maivana' => 'snack',
        'Zava-pisotro' => 'boisson',
        'Desserts' => 'dessert',
    ];

    return '<img class="vignette" src="/images/plats/' . ($images[$categorie] ?? 'plat') . '.jpg" alt="" width="36" height="36">';
}

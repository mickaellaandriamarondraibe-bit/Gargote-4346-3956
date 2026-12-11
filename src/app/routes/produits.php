<?php

// Gestion des produits.
// Garder /produits/nouveau avant /produits/@id.
$produitController = new ProductController();

Flight::route('GET /produits', [$produitController, 'index']);

Flight::route('GET /produits/nouveau', [$produitController, 'nouveau']);

Flight::route('POST /produits/nouveau', [$produitController, 'creer']);

Flight::route(
    'GET /produits/@id/modifier',
    [$produitController, 'modifierFormulaire']
);

Flight::route(
    'POST /produits/@id/modifier',
    [$produitController, 'modifier']
);

Flight::route('GET /produits/@id', [$produitController, 'show']);
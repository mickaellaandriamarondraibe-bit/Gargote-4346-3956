<?php

// Sommaire des routes : chaque partie du site a son propre fichier dans app/routes/.
// Ne pas ajouter de route ici, les écrire dans le fichier de la partie concernée.
require __DIR__ . '/routes/accueil.php';
require __DIR__ . '/routes/auth.php';
require __DIR__ . '/routes/clients.php';
require __DIR__ . '/routes/produits.php';
require __DIR__ . '/routes/categories.php';
require __DIR__ . '/routes/suppressions.php';
require __DIR__ . '/routes/commandes.php';
require __DIR__ . '/routes/tableau-de-bord.php';
require __DIR__ . '/routes/profil.php';
require __DIR__ . '/routes/admin.php';

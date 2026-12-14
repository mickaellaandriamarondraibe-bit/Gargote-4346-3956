<?php

// Profil et paramètres (niveau 2, étape 7).
// Les routes de cette partie s’écrivent uniquement dans ce fichier.

require_once __DIR__ . '/../repositories/Profil.php';
require_once __DIR__ . '/../controllers/ProfilController.php';

$profilController = new ProfilController();

Flight::route('GET /profil', [$profilController, 'afficher']);
Flight::route('POST /profil', [$profilController, 'enregistrer']);
Flight::route('POST /profil/mot-de-passe', [$profilController, 'changerMotDePasse']);
Flight::route('POST /profil/preferences', [$profilController, 'enregistrerPreferences']);

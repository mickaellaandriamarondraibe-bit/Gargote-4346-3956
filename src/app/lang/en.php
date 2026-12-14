<?php

// Textes en anglais. Mêmes clés que fr.php ; une clé oubliée ici s'affiche en français.
return [
    // Menu (partials/header.php)
    'menu.navigation' => 'Main navigation',
    'menu.accueil' => 'Home',
    'menu.clients' => 'Customers',
    'menu.commandes' => 'Orders',
    'menu.tableau_de_bord' => 'Dashboard',
    'menu.produits' => 'Products',
    'menu.administration' => 'Administration',
    'menu.profil' => 'My profile',
    'menu.deconnexion' => 'Log out',
    'menu.connexion' => 'Log in',
    'menu.inscription' => 'Sign up',
    'menu.contexte' => 'Street food · Since 2026',

    // Notifications (bandeau sous le menu)
    'notif.titre' => 'Notifications',
    'notif.stock_bas' => 'Alert: :nombre product(s) with :seuil units or fewer in stock.',
    'notif.retard' => 'Alert: :nombre order(s) not delivered for more than :heures hours.',
    'notif.voir' => 'See the list',

    // Titres des pages principales
    'page.espace_gestion' => 'MANAGEMENT AREA',
    'clients.titre' => 'Customers',
    'clients.sous_titre' => 'Find your customers’ contact details.',
    'produits.titre' => 'Products',
    'produits.sous_titre' => 'Browse products and their categories.',
    'commandes.titre' => 'Orders',
    'commandes.sous_titre' => 'Track orders and their status.',
    'tdb.titre' => 'Dashboard',
    'tdb.sous_titre' => 'The period’s activity at a glance.',

    // Profil
    'profil.sur_titre' => 'MY ACCOUNT',
    'profil.titre' => 'My profile',
    'profil.role' => 'Role:',
    'profil.role_note' => '(only the administrator can change it).',
    'profil.nom' => 'Full name',
    'profil.email' => 'E-mail address',
    'profil.enregistrer' => 'Save',
    'profil.modifie' => 'Your profile has been updated.',
    'profil.email_a_confirmer' => 'A confirmation link has been sent to :email. Your current address stays in use until you confirm.',
    'profil.email_limite' => 'Too many address change requests: try again in an hour. Your current address has not changed.',
    'profil.email_aide' => 'A new address is only saved after you click the confirmation link sent to it.',
    'profil.erreur_nom' => 'The name must be at least 2 characters long.',
    'profil.erreur_email' => 'The e-mail address is not valid.',
    'profil.erreur_email_pris' => 'This e-mail address is already in use.',
    'mdp.titre' => 'Change password',
    'mdp.ancien' => 'Current password',
    'mdp.nouveau' => 'New password (at least 8 characters)',
    'mdp.confirmation' => 'Confirm the new password',
    'mdp.bouton' => 'Change password',
    'mdp.change' => 'Your password has been changed.',
    'mdp.erreur_ancien' => 'The current password is incorrect.',
    'mdp.erreur_longueur' => 'The new password must be at least 8 characters long.',
    'mdp.erreur_confirmation' => 'The two passwords do not match.',

    // Préférences (formulaire du profil)
    'prefs.titre' => 'Preferences',
    'prefs.aide' => 'Saved on the server: you get them back every time you log in, from any browser.',
    'prefs.langue' => 'Interface language',
    'prefs.notifications' => 'Show notifications (low stock, late orders)',
    'prefs.bouton' => 'Save preferences',
    'prefs.enregistrees' => 'Your preferences have been saved.',
    'prefs.erreur_langue' => 'Choose a language from the list.',
];

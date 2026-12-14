<?php

// Textes en français (langue par défaut). Une clé = un texte.
// Toute clé ajoutée ici doit aussi être ajoutée dans en.php.
return [
    // Menu (partials/header.php)
    'menu.navigation' => 'Navigation principale',
    'menu.accueil' => 'Accueil',
    'menu.clients' => 'Clients',
    'menu.commandes' => 'Commandes',
    'menu.tableau_de_bord' => 'Tableau de bord',
    'menu.produits' => 'Produits',
    'menu.administration' => 'Administration',
    'menu.profil' => 'Mon profil',
    'menu.deconnexion' => 'Déconnexion',
    'menu.connexion' => 'Connexion',
    'menu.inscription' => 'Inscription',
    'menu.contexte' => 'Cuisine de rue · Depuis 2026',

    // Notifications (bandeau sous le menu)
    'notif.titre' => 'Notifications',
    'notif.stock_bas' => 'Alerte : :nombre produit(s) avec un stock de :seuil unités ou moins.',
    'notif.retard' => 'Alerte : :nombre commande(s) non livrée(s) depuis plus de :heures heures.',
    'notif.voir' => 'Voir la liste',

    // Titres des pages principales
    'page.espace_gestion' => 'ESPACE DE GESTION',
    'clients.titre' => 'Clients',
    'clients.sous_titre' => 'Retrouvez les coordonnées de votre clientèle.',
    'produits.titre' => 'Produits',
    'produits.sous_titre' => 'Consultez les produits et leurs catégories.',
    'commandes.titre' => 'Commandes',
    'commandes.sous_titre' => 'Suivez les commandes et leur statut.',
    'tdb.titre' => 'Tableau de bord',
    'tdb.sous_titre' => "L'activité de la période en un coup d'œil.",

    // Profil
    'profil.sur_titre' => 'MON COMPTE',
    'profil.titre' => 'Mon profil',
    'profil.role' => 'Rôle :',
    'profil.role_note' => "(seul l'administrateur peut le changer).",
    'profil.nom' => 'Nom complet',
    'profil.email' => 'Adresse e-mail',
    'profil.enregistrer' => 'Enregistrer',
    'profil.modifie' => 'Votre profil a été modifié.',
    'profil.email_a_confirmer' => 'Un lien de confirmation a été envoyé à :email. Votre adresse actuelle reste utilisée jusqu’à la confirmation.',
    'profil.email_limite' => 'Trop de demandes de changement d’adresse : réessayez dans une heure. Votre adresse actuelle n’a pas changé.',
    'profil.email_aide' => 'Une nouvelle adresse n’est enregistrée qu’après avoir cliqué sur le lien de confirmation qui lui est envoyé.',
    'profil.erreur_nom' => 'Le nom doit contenir au moins 2 caractères.',
    'profil.erreur_email' => 'L’adresse e-mail est invalide.',
    'profil.erreur_email_pris' => 'Cette adresse e-mail est déjà utilisée.',
    'mdp.titre' => 'Changer le mot de passe',
    'mdp.ancien' => 'Ancien mot de passe',
    'mdp.nouveau' => 'Nouveau mot de passe (8 caractères minimum)',
    'mdp.confirmation' => 'Confirmer le nouveau mot de passe',
    'mdp.bouton' => 'Changer le mot de passe',
    'mdp.change' => 'Votre mot de passe a été changé.',
    'mdp.erreur_ancien' => 'L’ancien mot de passe est incorrect.',
    'mdp.erreur_longueur' => 'Le nouveau mot de passe doit contenir au moins 8 caractères.',
    'mdp.erreur_confirmation' => 'Les deux mots de passe ne correspondent pas.',

    // Préférences (formulaire du profil)
    'prefs.titre' => 'Préférences',
    'prefs.aide' => 'Enregistrées sur le serveur : vous les retrouvez à chaque connexion, depuis n’importe quel navigateur.',
    'prefs.langue' => 'Langue de l’interface',
    'prefs.notifications' => 'Afficher les notifications (stock bas, commandes en retard)',
    'prefs.bouton' => 'Enregistrer les préférences',
    'prefs.enregistrees' => 'Vos préférences ont été enregistrées.',
    'prefs.erreur_langue' => 'Choisissez une langue de la liste.',
];

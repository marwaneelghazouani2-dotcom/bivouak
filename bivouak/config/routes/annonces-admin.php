<?php
/**
 * Routes : Annonces, recherche, premium, administration
 * Propriétaire : Taha · branche feature/annonces-admin
 * Format : [méthode HTTP, chemin, 'Espace\\Controleur@methode', rôle requis (facultatif)].
 */
return [
    ['GET', '/recherche', 'Visiteur\\RechercheController@index'],
    ['GET', '/api/annonces', 'Visiteur\\RechercheController@resultats'],
    ['GET', '/annonces/{id}', 'Visiteur\\AnnonceController@afficher'],
    ['GET', '/api/annonces/{id}/disponibilites', 'Visiteur\\AnnonceController@disponibilites'],
    ['GET', '/partenaire/annonces', 'Partenaire\\AnnonceController@index', 'partenaire'],
    ['GET', '/partenaire/annonces/creer', 'Partenaire\\AnnonceController@creer', 'partenaire'],
    ['POST', '/partenaire/annonces', 'Partenaire\\AnnonceController@enregistrer', 'partenaire'],
    ['GET', '/partenaire/annonces/{id}/modifier', 'Partenaire\\AnnonceController@modifier', 'partenaire'],
    ['POST', '/partenaire/annonces/{id}', 'Partenaire\\AnnonceController@mettreAJour', 'partenaire'],
    ['POST', '/api/partenaire/annonces/{id}/archiver', 'Partenaire\\AnnonceController@archiver', 'partenaire'],
    ['POST', '/api/partenaire/annonces/{id}/reactiver', 'Partenaire\\AnnonceController@reactiver', 'partenaire'],
    ['POST', '/api/partenaire/annonces/{id}/premium', 'Partenaire\\PremiumController@activer', 'partenaire'],
    ['GET', '/admin', 'Admin\\TableauBordController@index', 'admin'],
    ['GET', '/admin/categories', 'Admin\\CategorieController@index', 'admin'],
    ['POST', '/api/admin/categories', 'Admin\\CategorieController@enregistrer', 'admin'],
    ['POST', '/api/admin/categories/{id}', 'Admin\\CategorieController@mettreAJour', 'admin'],
    ['POST', '/api/admin/categories/{id}/supprimer', 'Admin\\CategorieController@supprimer', 'admin'],
    ['GET', '/admin/utilisateurs', 'Admin\\UtilisateurController@index', 'admin'],
    ['POST', '/api/admin/utilisateurs/{id}/bloquer', 'Admin\\UtilisateurController@bloquer', 'admin'],
    ['POST', '/api/admin/utilisateurs/{id}/reactiver', 'Admin\\UtilisateurController@reactiver', 'admin'],
    ['GET', '/admin/moderation', 'Admin\\ModerationController@index', 'admin'],
    ['POST', '/api/admin/annonces/{id}/supprimer', 'Admin\\ModerationController@supprimerAnnonce', 'admin'],
    ['POST', '/api/admin/commentaires/{id}/supprimer', 'Admin\\ModerationController@supprimerCommentaire', 'admin'],
    ['GET', '/admin/reclamations', 'Admin\\ReclamationController@index', 'admin'],
];

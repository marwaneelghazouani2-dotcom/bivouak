<?php
/**
 * Routes : Tableau de bord partenaire, profil, favoris, notifications
 * Propriétaire : Lamiae · branche feature/espaces
 * Format : [méthode HTTP, chemin, 'Espace\\Controleur@methode', rôle requis (facultatif)].
 */
return [
    ['GET', '/client/favoris', 'Client\\FavoriController@index', 'client'],
    ['POST', '/api/client/favoris/{annonceId}', 'Client\\FavoriController@basculer', 'client'],
    ['GET', '/partenaire', 'Partenaire\\TableauBordController@index', 'partenaire'],
    ['GET', '/partenaire/profil', 'Partenaire\\ProfilController@afficher', 'partenaire'],
    ['GET', '/client/notifications', 'Client\\NotificationController@index', 'client'],
    ['POST', '/api/client/notifications', 'Client\\NotificationController@mettreAJour', 'client'],
];

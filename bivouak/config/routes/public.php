<?php
/**
 * Routes : Espace public : accueil
 * Propriétaire : Lina · branche feature/espace-public
 * Format : [méthode HTTP, chemin, 'Espace\\Controleur@methode', rôle requis (facultatif)].
 */
return [
    ['GET', '/', 'Visiteur\\AccueilController@index'],
    ['GET', '/api/ping', 'Visiteur\\AccueilController@ping'],
];

<?php
/**
 * Routes : Messagerie, évaluations, notifications
 * Propriétaire : Marouane · branche feature/agent-messagerie
 * Format : [méthode HTTP, chemin, 'Espace\\Controleur@methode', rôle requis (facultatif)].
 */
return [
    ['GET', '/client/messages', 'Client\\MessagerieController@index', 'client'],
    ['GET', '/api/client/conversations/{id}/messages', 'Client\\MessagerieController@messages', 'client'],
    ['POST', '/api/client/conversations/{id}/messages', 'Client\\MessagerieController@envoyer', 'client'],
    ['GET', '/client/evaluations/{reservationId}', 'Client\\EvaluationController@formulaire', 'client'],
    ['POST', '/api/client/evaluations', 'Client\\EvaluationController@enregistrer', 'client'],
    ['GET', '/client/notifications', 'Client\\NotificationController@index', 'client'],
    ['POST', '/api/client/notifications', 'Client\\NotificationController@mettreAJour', 'client'],
    ['POST', '/api/partenaire/evaluations', 'Partenaire\\EvaluationClientController@enregistrer', 'partenaire'],
    ['GET', '/partenaire/messages', 'Partenaire\\MessagerieController@index', 'partenaire'],
    ['POST', '/api/partenaire/conversations/{id}/messages', 'Partenaire\\MessagerieController@envoyer', 'partenaire'],
];

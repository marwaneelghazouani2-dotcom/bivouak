<?php
/**
 * Routes : Messagerie (serveur), évaluations
 * Propriétaire : Marouane · branche feature/agent-messagerie
 * Format : [méthode HTTP, chemin, 'Espace\\Controleur@methode', rôle requis (facultatif)].
 */
return [
    ['GET', '/client/messages', 'Client\\MessagerieController@index', 'client'],
    ['GET', '/api/client/conversations/{id}/messages', 'Client\\MessagerieController@messages', 'client'],
    ['POST', '/api/client/conversations/{id}/messages', 'Client\\MessagerieController@envoyer', 'client'],
    ['GET', '/client/evaluations/{reservationId}', 'Client\\EvaluationController@formulaire', 'client'],
    ['POST', '/api/client/evaluations', 'Client\\EvaluationController@enregistrer', 'client'],
    ['POST', '/api/partenaire/evaluations', 'Partenaire\\EvaluationClientController@enregistrer', 'partenaire'],
    ['GET', '/partenaire/messages', 'Partenaire\\MessagerieController@index', 'partenaire'],
    ['POST', '/api/partenaire/conversations/{id}/messages', 'Partenaire\\MessagerieController@envoyer', 'partenaire'],
];

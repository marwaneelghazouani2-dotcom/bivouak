<?php
/**
 * Routes : Comptes, 2FA, réservations, demandes, disponibilités
 * Propriétaire : Ilyass · branche feature/comptes-reservations
 * Format : [méthode HTTP, chemin, 'Espace\\Controleur@methode', rôle requis (facultatif)].
 */
return [
    ['GET', '/inscription', 'Auth\\InscriptionController@formulaire'],
    ['POST', '/inscription', 'Auth\\InscriptionController@enregistrer'],
    ['GET', '/connexion', 'Auth\\ConnexionController@formulaire'],
    ['POST', '/connexion', 'Auth\\ConnexionController@verifier'],
    ['GET', '/connexion/verification', 'Auth\\ConnexionController@formulaireCode'],
    ['POST', '/connexion/verification', 'Auth\\ConnexionController@verifierCode'],
    ['POST', '/deconnexion', 'Auth\\ConnexionController@deconnexion'],
    ['GET', '/client/reservations', 'Client\\ReservationController@index', 'client'],
    ['POST', '/api/client/reservations/montant', 'Client\\ReservationController@calculerMontant', 'client'],
    ['POST', '/api/client/reservations', 'Client\\ReservationController@enregistrer', 'client'],
    ['POST', '/api/client/reservations/{id}/annuler', 'Client\\ReservationController@annuler', 'client'],
    ['GET', '/partenaire/demandes', 'Partenaire\\DemandeController@index', 'partenaire'],
    ['POST', '/api/partenaire/demandes/{id}/accepter', 'Partenaire\\DemandeController@accepter', 'partenaire'],
    ['POST', '/api/partenaire/demandes/{id}/refuser', 'Partenaire\\DemandeController@refuser', 'partenaire'],
    ['GET', '/partenaire/clients/{id}', 'Partenaire\\FicheClientController@afficher', 'partenaire'],
    ['GET', '/partenaire/disponibilites', 'Partenaire\\DisponibiliteController@index', 'partenaire'],
    ['POST', '/api/partenaire/disponibilites', 'Partenaire\\DisponibiliteController@enregistrer', 'partenaire'],
];

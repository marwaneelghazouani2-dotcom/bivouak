<?php

use App\Models\Administrateur;
use App\Models\Client;
use App\Models\Partenaire;

/*
| Comptes séparés (RG2) : un « guard » par type de compte.
|   Auth::guard('client')->user()      → App\Models\Client
|   Route::middleware('auth:partenaire') → réservé aux partenaires
| Propriétaire : Ilyass
*/

return [

    'defaults' => [
        'guard' => 'client',
        'passwords' => 'clients',
    ],

    'guards' => [
        'client' => ['driver' => 'session', 'provider' => 'clients'],
        'partenaire' => ['driver' => 'session', 'provider' => 'partenaires'],
        'admin' => ['driver' => 'session', 'provider' => 'administrateurs'],
    ],

    'providers' => [
        'clients' => ['driver' => 'eloquent', 'model' => Client::class],
        'partenaires' => ['driver' => 'eloquent', 'model' => Partenaire::class],
        'administrateurs' => ['driver' => 'eloquent', 'model' => Administrateur::class],
    ],

    // Réinitialisation du mot de passe : non utilisée pour l'instant (pas de table dédiée)
    'passwords' => [
        'clients' => [
            'provider' => 'clients',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,

];

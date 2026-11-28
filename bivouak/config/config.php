<?php
/**
 * Configuration lue dans les variables d'environnement (.env ou Docker).
 * Aucun mot de passe ici : ce fichier peut être versionné.
 */
use App\Core\Env;

return [
    'app' => [
        'name'  => Env::get('APP_NAME', 'Bivouak'),
        'debug' => Env::get('APP_DEBUG', '0') === '1',
        'url'   => Env::get('APP_URL', 'http://localhost:8080'),
    ],
    'db' => [
        'host'     => Env::get('DB_HOST', 'localhost'),
        'port'     => (int) Env::get('DB_PORT', '3306'),
        'name'     => Env::get('DB_NAME', 'bivouak'),
        'user'     => Env::get('DB_USER', 'root'),
        'password' => Env::get('DB_PASSWORD', ''),
        'charset'  => 'utf8mb4',
    ],
    'mail' => [
        'host' => Env::get('MAIL_HOST', 'localhost'),
        'port' => (int) Env::get('MAIL_PORT', '1025'),
        'from' => Env::get('MAIL_FROM', 'agent@bivouak.ma'),
    ],
    // Règles métier chiffrées du cahier des charges
    'regles' => [
        'premium_durees_jours' => [7, 15, 30],  // RG8
        'relances_jours'       => [2, 5],       // RG18
        'publication_avis_jours' => 7,          // RG21
        'note_min' => 1,                        // RG20
        'note_max' => 5,
    ],
];

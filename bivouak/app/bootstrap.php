<?php
/**
 * Démarrage commun au site (public/index.php) et à l'agent (bin/agent.php).
 */
declare(strict_types=1);

define('ROOT', dirname(__DIR__));

// Chargement automatique PSR-4 : App\Controllers\Client\ReservationController
// → app/Controllers/Client/ReservationController.php
spl_autoload_register(function (string $class): void {
    if (str_starts_with($class, 'App\\')) {
        $file = ROOT . '/app/' . str_replace('\\', '/', substr($class, 4)) . '.php';
        if (is_file($file)) {
            require $file;
        }
    }
});

require ROOT . '/app/Core/helpers.php';

App\Core\Env::load(ROOT . '/.env');
$config = require ROOT . '/config/config.php';

if ($config['app']['debug']) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
}

App\Core\Database::configure($config['db']);

return $config;

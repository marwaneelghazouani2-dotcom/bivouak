<?php
/**
 * Contrôleur frontal : point d'entrée unique du site.
 */
require dirname(__DIR__) . '/app/bootstrap.php';

session_start();

// Chaque membre a son fichier de routes dans config/routes/
$routes = [];
foreach (glob(ROOT . '/config/routes/*.php') as $fichier) {
    $routes = array_merge($routes, require $fichier);
}

$router = new App\Core\Router($routes);
$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);

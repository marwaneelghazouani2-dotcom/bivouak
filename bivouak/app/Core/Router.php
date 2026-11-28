<?php
namespace App\Core;

/**
 * Associe une URL à une méthode de contrôleur et vérifie le rôle requis.
 */
class Router
{
    public function __construct(private array $routes)
    {
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = $this->cleanPath($uri);

        foreach ($this->routes as $route) {
            [$routeMethod, $routePath, $action] = $route;
            $role = $route[3] ?? null;
            if ($routeMethod !== $method) {
                continue;
            }
            $pattern = '#^' . preg_replace('#\{[a-zA-Z]+\}#', '([^/]+)', $routePath) . '$#';
            if (!preg_match($pattern, $path, $params)) {
                continue;
            }
            array_shift($params);

            if ($role !== null && !Auth::aLeRole($role)) {
                $this->refuser(str_starts_with($path, '/api/'));
                return;
            }
            if ($method === 'POST' && !Csrf::check($_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null)) {
                http_response_code(419);
                echo 'Jeton CSRF invalide.';
                return;
            }

            [$controller, $action] = explode('@', $action);
            $class = 'App\\Controllers\\' . $controller;
            (new $class())->$action(...$params);
            return;
        }

        http_response_code(404);
        (new ErrorController())->notFound();
    }

    private function refuser(bool $api): void
    {
        if ($api) {
            http_response_code(403);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['erreur' => 'Accès refusé']);
            return;
        }
        header('Location: ' . url('/connexion'));
    }

    /** Retire la query string et le sous-dossier éventuel (ex. /bivouak/public). */
    private function cleanPath(string $uri): string
    {
        $path = parse_url($uri, PHP_URL_PATH) ?? '/';
        $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
        if ($base !== '' && str_starts_with($path, $base)) {
            $path = substr($path, strlen($base));
        }
        return '/' . trim($path, '/');
    }
}

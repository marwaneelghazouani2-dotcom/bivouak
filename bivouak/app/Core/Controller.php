<?php
namespace App\Core;

/**
 * Contrôleur de base : tous les contrôleurs en héritent.
 */
class Controller
{
    /** Affiche une vue de app/Views dans un gabarit (layouts/). */
    protected function render(string $view, array $data = [], string $layout = 'main'): void
    {
        extract($data);
        ob_start();
        require ROOT . "/app/Views/$view.php";
        $content = ob_get_clean();
        require ROOT . "/app/Views/layouts/$layout.php";
    }

    /** Réponse JSON pour les appels AJAX. */
    protected function json(mixed $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . url($path));
        exit;
    }

    /** Données reçues en JSON (AJAX) ou en formulaire classique. */
    protected function input(): array
    {
        $json = json_decode(file_get_contents('php://input') ?: '', true);
        return is_array($json) ? $json : $_POST;
    }

    /** Réponse provisoire des actions AJAX pas encore codées. */
    protected function aImplementer(string $reference): void
    {
        $this->json(['erreur' => "Non implémenté ($reference)"], 501);
    }
}

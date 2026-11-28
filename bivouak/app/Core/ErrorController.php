<?php
namespace App\Core;

class ErrorController extends Controller
{
    public function notFound(): void
    {
        $this->render('errors/404', ['title' => 'Page introuvable']);
    }
}

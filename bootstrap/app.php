<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Visiteur non connecté sur une page protégée → page de connexion
        $middleware->redirectGuestsTo('/connexion');
        // Compte déjà connecté sur /connexion ou /inscription → son tableau de bord
        $middleware->redirectUsersTo(function () {
            foreach (['admin' => '/admin', 'partenaire' => '/partenaire', 'client' => '/client'] as $garde => $page) {
                if (auth($garde)->check()) {
                    return $page;
                }
            }
            return '/';
        });
        // En ligne (Railway), le HTTPS s'arrête au proxy : on lui fait confiance pour que
        // les liens et les fichiers CSS/JS soient générés en https:// (Marouane)
        $middleware->trustProxies(at: '*');
        // RG3 : un compte bloqué pendant qu'il est connecté est déconnecté (Ilyass)
        $middleware->web(append: [\App\Http\Middleware\DeconnecterCompteBloque::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api', 'api/*') || $request->expectsJson(),
        );
    })->create();

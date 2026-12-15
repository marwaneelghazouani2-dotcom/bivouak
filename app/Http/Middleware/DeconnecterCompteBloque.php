<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * RG3 : un compte bloqué par l'administrateur ne peut plus utiliser le site.
 * S'il était déjà connecté au moment du blocage, il est déconnecté à sa requête suivante.
 * Ajouté au groupe « web » dans bootstrap/app.php.
 * Propriétaire : Ilyass
 */
class DeconnecterCompteBloque
{
    /** Seuls les clients et les partenaires peuvent être bloqués (l'administrateur, non) */
    private const GARDES = ['client', 'partenaire'];

    public function handle(Request $request, Closure $next): Response
    {
        foreach (self::GARDES as $garde) {
            $compte = Auth::guard($garde)->user();

            if ($compte && $compte->statut_compte === 'bloque') {
                Auth::guard($garde)->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                // Même texte et mêmes clés que la messagerie (« erreur ») et le contrat AJAX (« message »)
                if ($request->is('api/*') || $request->expectsJson()) {
                    return response()->json([
                        'message' => 'Votre compte est bloqué.',
                        'erreur'  => 'Votre compte est bloqué.',
                    ], 403);
                }

                return redirect()->route('connexion')
                    ->withErrors(['email' => "Ce compte a été bloqué par l'administrateur."]);
            }
        }

        return $next($request);
    }
}

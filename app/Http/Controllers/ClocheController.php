<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

/**
 * Cloche de l'en-tête, relue en AJAX toutes les 10 secondes (public/js/app.js).
 * Les données des deux vues viennent de AppServiceProvider (View::composer).
 */
class ClocheController extends Controller
{
    /** GET /api/cloche — La cloche du client ou du partenaire connecté, à jour */
    public function actualiser(): JsonResponse
    {
        $vue = Auth::guard('client')->check() ? 'partials.cloche-notifications' : 'partials.cloche-partenaire';

        return response()->json(['html' => view($vue)->render()]);
    }
}

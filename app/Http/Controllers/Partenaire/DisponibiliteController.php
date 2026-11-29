<?php

namespace App\Http\Controllers\Partenaire;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * BF-30 · RG9, RG10
 * Propriétaire : Taha
 */
class DisponibiliteController extends Controller
{
    /** GET /partenaire/disponibilites — Disponibilités */
    public function index(): View
    {
        return view('partenaire.disponibilites', ['titre' => 'Disponibilités']);
    }

    /** POST /api/partenaire/disponibilites — Bloquer ou libérer des dates */
    public function enregistrer(Request $request): JsonResponse
    {
        // TODO : valider, traiter, puis répondre en JSON
        return response()->json(['erreur' => 'Non implémenté : Bloquer ou libérer des dates (BF-30)'], 501);
    }
}

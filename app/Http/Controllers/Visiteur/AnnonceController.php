<?php

namespace App\Http\Controllers\Visiteur;

use App\Http\Controllers\Controller;
use App\Models\Annonce;
use App\Models\Categorie;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * CU1 · BF-08 · RG24
 * Propriétaire : Lina
 */
class AnnonceController extends Controller
{
    /** GET /annonces/{id} — Détail d'une annonce */
    public function afficher(string $id): View
    {
        $annonce = Annonce::from('V_ANNONCE_VISIBLE')
            ->where('id_annonce', $id)
            ->with(['photos', 'partenaire'])
            ->firstOrFail();

        return view('visiteur.annonce', [
            'titre'     => $annonce->titre,
            'annonce'   => $annonce,
            'photos'    => $annonce->photos,
            'categorie' => Categorie::find($annonce->id_categorie),
        ]);
    }

    /** GET /api/annonces/{id}/disponibilites — Dates disponibles */
    public function disponibilites(Request $request, string $id): JsonResponse
    {
        $donnees = $request->validate([
            'date_debut' => 'nullable|date|required_with:date_fin',
            'date_fin'   => 'nullable|date|required_with:date_debut|after_or_equal:date_debut',
        ]);

        $annonce = Annonce::from('V_ANNONCE_V

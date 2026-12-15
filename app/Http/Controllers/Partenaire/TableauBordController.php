<?php

namespace App\Http\Controllers\Partenaire;

use App\Http\Controllers\Controller;
use App\Models\Annonce;
use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * BF-26
 * Propriétaire : Lina
 */
class TableauBordController extends Controller
{
    /** GET /partenaire — Espace partenaire */
    public function index(): View
    {
        $idPartenaire = Auth::guard('partenaire')->id();
        $annonces = Annonce::where('id_partenaire', $idPartenaire)
            ->orderByDesc('date_creation')
            ->get();
        $reservations = Reservation::whereIn('id_annonce', $annonces->pluck('id_annonce'))
            ->orderByDesc('date_demande')
            ->get();
        $gains = Reservation::gainsPartenaire($idPartenaire);

        return view('partenaire.tableau-bord', [
            'titre'        => 'Espace partenaire',
            'annonces'     => $annonces,
            'reservations' => $reservations,
            'gains'        => $gains,
            'chiffres'     => [
                'annonces'             => $annonces->count(),
                'annonces_actives'     => $annonces->where('statut', Annonce::STATUT_ACTIVE)->count(),
                'reservations'         => $reservations->count(),
                'reservations_attente' => $reservations->where('statut', Reservation::STATUT_EN_ATTENTE)->count(),
                'reservations_terminees' => $reservations->where('statut', Reservation::STATUT_TERMINEE)->count(),
            ],
        ]);
    }
}

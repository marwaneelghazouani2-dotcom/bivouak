<?php

namespace App\Http\Controllers\Partenaire;

use App\Http\Controllers\Controller;
use App\Models\Annonce;
use App\Models\Partenaire;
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
        $partenaire = Partenaire::findOrFail($idPartenaire);
        $annonces = Annonce::where('id_partenaire', $idPartenaire)
            ->orderByDesc('date_creation')
            ->get();
        $reservations = Reservation::with('annonce')
            ->whereIn('id_annonce', $annonces->pluck('id_annonce'))
            ->orderByDesc('date_demande')
            ->get();
        $gains = Reservation::gainsPartenaire($idPartenaire);
        $derniereAnnonce = $annonces->first();

        return view('partenaire.tableau-bord', [
            'titre'        => 'Espace partenaire',
            'partenaire'   => $partenaire,
            'annonces'     => $annonces,
            'reservations' => $reservations,
            'reservations_recentes' => $reservations->take(4),
            'coordonnees'  => $this->coordonnees($derniereAnnonce),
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

    private function coordonnees(?Annonce $annonce): string
    {
        $lat = $annonce?->latitude ?? 35.5785;
        $lng = $annonce?->longitude ?? -5.3684;

        return number_format(abs((float) $lat), 2) . '° ' . ($lat >= 0 ? 'N' : 'S') . ' · '
            . number_format(abs((float) $lng), 2) . '° ' . ($lng >= 0 ? 'E' : 'O');
    }
}

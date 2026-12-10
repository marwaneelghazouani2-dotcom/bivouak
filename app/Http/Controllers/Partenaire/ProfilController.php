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
class ProfilController extends Controller
{
    /** GET /partenaire/profil — Mon profil et historique */
    public function afficher(): View
    {
        $idPartenaire = Auth::guard('partenaire')->id();
        $annonces = Annonce::where('id_partenaire', $idPartenaire)->get();
        $reservations = Reservation::whereIn('id_annonce', $annonces->pluck('id_annonce'))
            ->with(['annonce', 'client'])
            ->orderByDesc('date_demande')
            ->get();

        return view('partenaire.profil', [
            'titre'        => 'Mon profil et historique',
            'partenaire'   => Auth::guard('partenaire')->user(),
            'annonces'     => $annonces,
            'reservations' => $reservations,
            'historique'   => $reservations,
        ]);
    }
}

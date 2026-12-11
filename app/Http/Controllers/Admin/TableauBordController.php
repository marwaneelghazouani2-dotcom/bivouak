<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Annonce;
use App\Models\Client;
use App\Models\Partenaire;
use App\Models\Reservation;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * CU21 · BF-54
 * Propriétaire : Lamiae
 */
class TableauBordController extends Controller
{
    /** GET /admin — Tableau de bord */
    public function index(): View
    {
        return view('admin.tableau-bord', [
            'titre' => 'Tableau de bord',
            'nombreUtilisateurs' => Client::query()->count() + Partenaire::query()->count(),
            'nombreAnnonces' => Annonce::query()->count(),
            'nombreReservations' => Reservation::query()->count(),
            'nombrePremiumActives' => DB::table('V_ANNONCE_PREMIUM_ACTIVE')->count(),
        ]);
    }
}

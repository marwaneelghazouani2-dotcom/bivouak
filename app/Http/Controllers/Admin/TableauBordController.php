<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Annonce;
use App\Models\Client;
use App\Models\EvaluationClient;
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
            'statistiques' => [
                'clients' => Client::query()->count(),
                'partenaires' => Partenaire::query()->count(),
                'annonces' => Annonce::query()->where('statut', 'Active')->count(),
                'reservations' => Reservation::query()->count(),
                'avis' => EvaluationClient::query()->where('statut_publication', 'Publie')->count(),
                'annonces premium' => DB::table('OPTION_PREMIUM')
                    ->whereDate('date_debut', '<=', now()->toDateString())
                    ->whereDate('date_fin', '>=', now()->toDateString())
                    ->count(),
            ],
        ]);
    }
}

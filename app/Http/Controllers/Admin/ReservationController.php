<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'statut' => ['nullable', Rule::in(array_keys(Reservation::LIBELLES))],
        ]);

        $requete = Reservation::query()
            ->with(['client', 'annonce.partenaire'])
            ->orderByDesc('date_demande');

        if (! empty($filters['statut'])) {
            $requete->where('statut', $filters['statut']);
        }

        return view('admin.reservations', [
            'titre' => 'Suivi des réservations',
            'reservations' => $requete->paginate(20)->withQueryString(),
            'statistiques' => Reservation::query()
                ->selectRaw('statut, COUNT(*) AS total')
                ->groupBy('statut')
                ->pluck('total', 'statut'),
            'statutSelectionne' => $filters['statut'] ?? '',
        ]);
    }
}

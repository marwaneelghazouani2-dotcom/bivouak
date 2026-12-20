<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OptionPremium;
use Illuminate\View\View;

class PremiumController extends Controller
{
    public function index(): View
    {
        $periodes = OptionPremium::query()
            ->with('annonce.partenaire')
            ->orderByDesc('date_debut')
            ->orderByDesc('id_premium')
            ->get();

        return view('admin.premium', [
            'titre' => 'Annonces Premium',
            'periodes' => $periodes,
            'nombreActives' => $periodes->filter(
                fn (OptionPremium $periode) => $periode->date_debut->lte(today())
                    && $periode->date_fin->gte(today())
            )->count(),
            'nombreAvenir' => $periodes->filter(
                fn (OptionPremium $periode) => $periode->date_debut->gt(today())
            )->count(),
            'nombreExpirees' => $periodes->filter(
                fn (OptionPremium $periode) => $periode->date_fin->lt(today())
            )->count(),
        ]);
    }
}

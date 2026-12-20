<?php

namespace App\Http\Controllers\Partenaire;

use App\Http\Controllers\Controller;
use App\Models\Annonce;
use App\Models\Partenaire;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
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
        $partenaire = Partenaire::query()->findOrFail($idPartenaire);
        $annonces = Annonce::where('id_partenaire', $idPartenaire)->get();
        $reservations = Reservation::whereIn('id_annonce', $annonces->pluck('id_annonce'))
            ->with(['annonce', 'client'])
            ->orderByDesc('date_demande')
            ->get();

        return view('partenaire.profil', [
            'titre'        => 'Mon profil et historique',
            'partenaire'   => $partenaire,
            'annonces'     => $annonces,
            'reservations' => $reservations,
            'historique'   => $reservations,
        ]);
    }

    public function mettreAJour(Request $request): RedirectResponse
    {
        $partenaire = Partenaire::query()->findOrFail(Auth::guard('partenaire')->id());

        $donnees = $request->validate([
            'surnom' => [
                'required',
                'string',
                'max:50',
                Rule::unique('PARTENAIRE', 'surnom')->ignore($partenaire->id_partenaire, 'id_partenaire'),
            ],
            'nom_complet' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('PARTENAIRE', 'email')->ignore($partenaire->id_partenaire, 'id_partenaire'),
                Rule::unique('CLIENT', 'email'),
                Rule::unique('ADMINISTRATEUR', 'email'),
            ],
            'telephone' => ['nullable', 'string', 'max:20'],
            'adresse' => ['nullable', 'string'],
        ]);

        $partenaire->fill($donnees)->save();

        return redirect()
            ->route('partenaire.profil')
            ->with('succes', 'Votre profil a été mis à jour.');
    }
}

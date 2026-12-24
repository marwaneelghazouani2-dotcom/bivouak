<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function afficher(): View
    {
        return view('client.profil', [
            'titre' => 'Mon profil',
            'client' => Client::query()->findOrFail(Auth::guard('client')->id()),
        ]);
    }

    public function mettreAJour(Request $request): RedirectResponse
    {
        $client = Client::query()->findOrFail(Auth::guard('client')->id());

        $donnees = $request->validate([
            'surnom' => [
                'required',
                'string',
                'max:50',
                Rule::unique('CLIENT', 'surnom')->ignore($client->id_client, 'id_client'),
            ],
            'nom_complet' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('CLIENT', 'email')->ignore($client->id_client, 'id_client'),
                Rule::unique('PARTENAIRE', 'email'),
                Rule::unique('ADMINISTRATEUR', 'email'),
            ],
            'telephone' => ['nullable', 'string', 'max:20'],
            'adresse' => ['nullable', 'string'],
        ]);

        $client->fill($donnees)->save();

        return redirect()
            ->route('client.profil')
            ->with('succes', 'Votre profil a été mis à jour.');
    }
}

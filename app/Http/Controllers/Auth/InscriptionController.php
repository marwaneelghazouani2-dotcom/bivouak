<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
/**
 * CU2 · BF-03 · RG2
 * Propriétaire : Ilyass
 */
class InscriptionController extends Controller
{
    /** GET /inscription — Créer un compte */
    public function formulaire(): View
    {
        return view('auth.inscription', ['titre' => 'Créer un compte']);
    }

    /** POST /inscription — Créer un compte */
    public function enregistrer(Request $request): RedirectResponse
    {
         $data = $request->validate([
            'surnom'       => 'required|string|max:50|unique:CLIENT,surnom',
            'nom_complet'  => 'required|string|max:100',
            'email'        => 'required|email|max:150|unique:CLIENT,email',
            'telephone'    => 'nullable|string|max:20',
            'adresse'      => 'nullable|string',
            'mot_de_passe' => 'required|string|min:8|confirmed',
        ]);
        Client::create([
    'surnom'            => $data['surnom'],
    'nom_complet'       => $data['nom_complet'],
    'email'             => $data['email'],
    'telephone'         => $data['telephone'] ?? null,
    'adresse'           => $data['adresse'] ?? null,
    'mot_de_passe_hash' => Hash::make($data['mot_de_passe']),
]);
        return redirect()->route('connexion')->with('success', 'Votre compte a été créé avec succès. Vous pouvez maintenant vous connecter.');
    }
}

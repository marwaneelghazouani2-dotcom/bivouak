<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Partenaire;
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
    private const EMAIL_UNIQUE = 'required|email|max:150|unique:CLIENT,email|unique:PARTENAIRE,email|unique:ADMINISTRATEUR,email';

    /** Ce qui change d'un type de compte à l'autre */
    private const TYPES = [
        'client' => [
            'modele' => Client::class,
            'table'  => 'CLIENT',
        ],
        'partenaire' => [
            'modele' => Partenaire::class,
            'table'  => 'PARTENAIRE',
        ],
    ];

    /** GET /inscription */
    public function formulaire(Request $request): View
    {
        $type = $request->query('type', 'client');
        if (! is_string($type) || ! array_key_exists($type, self::TYPES)) {
            $type = 'client';
        }

        return $this->afficher($type);
    }

    /** POST /inscription */
    public function enregistrer(Request $request): RedirectResponse
    {
        $type = $request->validate([
            'type' => 'required|in:client,partenaire',
        ])['type'];

        return $this->creer($request, $type);
    }

    /** GET /inscription/partenaire */
    public function formulairePartenaire(): RedirectResponse
    {
        return redirect()->route('inscription', ['type' => 'partenaire']);
    }

    /** POST /inscription/partenaire */
    public function enregistrerPartenaire(Request $request): RedirectResponse
    {
        return $this->creer($request, 'partenaire');
    }

    private function afficher(string $type): View
    {
        return view('auth.inscription', [
            'titre' => 'Créer un compte',
            'type' => old('type', $type),
        ]);
    }

    private function creer(Request $request, string $type): RedirectResponse
    {
        $config = self::TYPES[$type];

        $data = $request->validate([
            'surnom'       => 'required|string|max:50|unique:' . $config['table'] . ',surnom',
            'nom_complet'  => 'required|string|max:100',
            'email'        => self::EMAIL_UNIQUE,
            'telephone'    => 'nullable|string|max:20',
            'adresse'      => 'nullable|string',
            'mot_de_passe' => 'required|string|min:8|confirmed',
        ]);

        $config['modele']::create([
            'surnom'            => $data['surnom'],
            'nom_complet'       => $data['nom_complet'],
            'email'             => $data['email'],
            'telephone'         => $data['telephone'] ?? null,
            'adresse'           => $data['adresse'] ?? null,
            'mot_de_passe_hash' => Hash::make($data['mot_de_passe']),
        ]);

        return redirect()->route('connexion')
            ->with('succes', 'Compte créé. Vous pouvez vous connecter.');
    }
}
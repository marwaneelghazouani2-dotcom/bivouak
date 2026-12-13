<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;
use App\Services\DeuxFacteurs;
use App\Models\Administrateur;
use App\Models\Partenaire;

/**
 * CU3 · BF-04, BF-50 · RG1, RG3
 * Propriétaire : Ilyass
 */
class ConnexionController extends Controller
{   
        private const COMPTES = [
        'client'     => Client::class,
        'partenaire' => Partenaire::class,
        'admin'      => Administrateur::class,
    ];

    /** Page d'arrivée après la connexion : le tableau de bord de chaque type de compte */
    private const TABLEAUX_DE_BORD = [
        'client'     => 'client.tableau-bord',
        'partenaire' => 'partenaire.tableau-bord',
        'admin'      => 'admin.tableau-bord',
    ];

    /** GET /connexion — Se connecter */
    public function formulaire(): View
    {
        return view('auth.connexion', ['titre' => 'Se connecter']);
    }

    /** POST /connexion — Se connecter */
    public function verifier(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email'        => 'required|email',
            'mot_de_passe' => 'required|string',
        ]);

        // Limite de tentatives : 5 essais ratés par email et par adresse IP, puis 15 minutes d'attente
        $cle = 'connexion:' . Str::lower($data['email']) . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($cle, 5)) {
            $minutes = (int) ceil(RateLimiter::availableIn($cle) / 60);
            return back()
                ->withErrors(['email' => "Trop de tentatives. Réessayez dans $minutes minute(s)."])
                ->withInput($request->only('email'));
        }

        foreach (self::COMPTES as $type => $modele) {
            $compte = $modele::where('email', $data['email'])->first();

            if (! $compte || ! Hash::check($data['mot_de_passe'], $compte->mot_de_passe_hash)) {
                continue;
            }

            if (($compte->statut_compte ?? null) === 'bloque') {
                return back()
                    ->withErrors(['email' => 'Ce compte est bloqué.'])
                    ->withInput($request->only('email'));
            }

            RateLimiter::clear($cle);          // bon mot de passe : le compteur repart à zéro
            DeuxFacteurs::envoyer($type, $compte->getKey(), $compte->email);

            return redirect()->route('connexion.code');
        }

        RateLimiter::hit($cle, 900);          // un essai raté de plus, compté pendant 15 minutes (900 s)
        return back()
            ->withErrors(['email' => 'Email ou mot de passe incorrect.'])
            ->withInput($request->only('email'));
    }

    /** GET /connexion/verification — Vérification en deux étapes */
    public function formulaireCode(): View|RedirectResponse
    {
        if (!DeuxFacteurs::enAttente()) {
            return redirect()->route('connexion');
        }

        return view('auth.verification', ['titre' => 'Vérification en deux étapes']);
    }

    /** POST /connexion/verification — Vérification en deux étapes */
    public function verifierCode(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => 'required|string|size:6',
        ]);
        $etat = DeuxFacteurs::verifier($data['code']);
        if ($etat === 'ok') {
            $info=DeuxFacteurs::donnees();
            DeuxFacteurs::effacer();
            $modele = self::COMPTES[$info['garde']];
            Auth::guard($info['garde'])->login($modele::find($info['id']));
            $request->session()->regenerate();
            // Chaque compte arrive sur son tableau de bord (client, partenaire ou admin)
            return redirect()->route(self::TABLEAUX_DE_BORD[$info['garde']]);
        }
        if($etat !== 'invalide') {
            DEUXFacteurs::effacer();
            return redirect()->route('connexion')->withErrors(['code' => 'Le code de vérification a expiré ou a été bloqué. Veuillez vous reconnecter.']);
        }
        return back()->withErrors(['code' => 'Code incorrect.']);
    }

    /** POST /deconnexion — Déconnexion */
    public function deconnexion(Request $request): RedirectResponse
    {
        foreach (['client', 'partenaire', 'admin'] as $guard) {
            if (Auth::guard($guard)->check()) {
                Auth::guard($guard)->logout();
                break;
            }
        }
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('accueil');
    }
}
<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use App\Services\DeuxFacteurs;

/**
 * CU3 · BF-04, BF-50 · RG1, RG3
 * Propriétaire : Ilyass
 */
class ConnexionController extends Controller
{
    /** GET /connexion — Se connecter */
    public function formulaire(): View
    {
        return view('auth.connexion', ['titre' => 'Se connecter']);
    }

    /** POST /connexion — Se connecter */
    public function verifier(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => 'required|email',
            'mot_de_passe' => 'required|string',
        ]);
        $client = Client::where('email', $data['email'])->first();
        if (!$client || !Hash::check($data['mot_de_passe'], $client->mot_de_passe_hash)) {
            return back()->withErrors(['email' => 'Identifiants invalides.'])->withInput($request->only('email'));
        }
        if($client->statut === Client::STATUT_BLOQUE) {
            return back()->withErrors(['email' => 'Votre compte est bloqué.'])->withInput($request->only('email'));
        }
               DeuxFacteurs::envoyer('client', $client->id_client, $client->email);

        return redirect()->route('connexion.code');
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
            Auth::guard($info['garde'])->login(Client::find($info['id']));
            $request->session()->regenerate();
        return redirect()->route('accueil');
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

<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\CodeReinitialisationMotDePasseMail;
use App\Models\Administrateur;
use App\Models\Client;
use App\Models\Partenaire;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class MotDePasseOublieController extends Controller
{
    private const COMPTES = [
        'client' => Client::class,
        'partenaire' => Partenaire::class,
        'admin' => Administrateur::class,
    ];

    private const CLE_SESSION = 'reinitialisation_mot_de_passe';

    private const DUREE_CODE_MINUTES = 10;

    private const DUREE_AUTORISATION_MINUTES = 5;

    private const ESSAIS_MAX = 5;

    public function formulaire(): View
    {
        return view('auth.mot-de-passe-oublie', ['titre' => 'Mot de passe oublié']);
    }

    public function envoyerCode(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:150'],
        ]);
        $email = Str::lower($data['email']);
        $cleLimite = 'reinitialisation:'.hash('sha256', $request->ip().'|'.$email);

        if (RateLimiter::tooManyAttempts($cleLimite, 3)) {
            return back()
                ->withErrors(['email' => 'Trop de demandes. Réessayez dans quelques minutes.'])
                ->withInput();
        }

        RateLimiter::hit($cleLimite, 600);
        $request->session()->forget(self::CLE_SESSION);
        $comptes = collect(self::COMPTES)
            ->map(fn (string $modele, string $type) => $modele::query()
                ->whereRaw('LOWER(email) = ?', [$email])
                ->first())
            ->filter();

        $etat = [
            'type' => null,
            'id' => null,
            'email' => $data['email'],
            'code_hash' => Hash::make((string) random_int(0, 999999)),
            'expire' => now()->addMinutes(self::DUREE_CODE_MINUTES)->timestamp,
            'essais' => 0,
        ];
        if ($comptes->count() === 1) {
            $type = $comptes->keys()->first();
            $compte = $comptes->first();
            $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

            try {
                Mail::to($compte->email)->send(new CodeReinitialisationMotDePasseMail([
                    'code' => $code,
                    'minutes' => self::DUREE_CODE_MINUTES,
                ]));
            } catch (Throwable $erreur) {
                report($erreur);

                return back()
                    ->withErrors(['email' => "Le code n'a pas pu être envoyé. Réessayez dans un instant."])
                    ->withInput();
            }

            $etat['type'] = $type;
            $etat['id'] = $compte->getKey();
            $etat['email'] = $compte->email;
            $etat['code_hash'] = Hash::make($code);
        }

        $request->session()->put(self::CLE_SESSION, $etat);

        return redirect()->route('mot-de-passe-oublie.code');
    }

    public function formulaireCode(Request $request): View|RedirectResponse
    {
        $etat = $request->session()->get(self::CLE_SESSION);

        if (! $etat || now()->timestamp > $etat['expire']) {
            $request->session()->forget(self::CLE_SESSION);

            return redirect()->route('mot-de-passe-oublie')
                ->withErrors(['email' => 'Demandez un nouveau code de vérification.']);
        }

        return view('auth.mot-de-passe-oublie-code', [
            'titre' => 'Vérifier votre adresse e-mail',
            'email' => $this->masquerEmail($etat['email']),
        ]);
    }

    public function verifierCode(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'size:6', 'regex:/^[0-9]{6}$/'],
        ]);
        $etat = $request->session()->get(self::CLE_SESSION);

        if (! $etat || now()->timestamp > $etat['expire'] || $etat['essais'] >= self::ESSAIS_MAX) {
            $request->session()->forget(self::CLE_SESSION);

            return redirect()->route('mot-de-passe-oublie')
                ->withErrors(['email' => 'Le code a expiré ou a été bloqué. Demandez-en un nouveau.']);
        }

        $codeValide = $etat['type'] !== null
            && $etat['id'] !== null
            && Hash::check($data['code'], $etat['code_hash']);

        if (! $codeValide) {
            $etat['essais']++;
            $request->session()->put(self::CLE_SESSION, $etat);

            if ($etat['essais'] >= self::ESSAIS_MAX) {
                $request->session()->forget(self::CLE_SESSION);

                return redirect()->route('mot-de-passe-oublie')
                    ->withErrors(['email' => 'Trop de codes incorrects. Demandez-en un nouveau.']);
            }

            return back()->withErrors(['code' => 'Le code saisi est incorrect.']);
        }

        $request->session()->forget(self::CLE_SESSION);
        $request->session()->regenerate();
        $request->session()->put(self::CLE_SESSION.'.autorise', [
            'type' => $etat['type'],
            'id' => $etat['id'],
            'expire' => now()->addMinutes(self::DUREE_AUTORISATION_MINUTES)->timestamp,
        ]);

        return redirect()->route('mot-de-passe-oublie.nouveau');
    }

    public function formulaireNouveauMotDePasse(Request $request): View|RedirectResponse
    {
        if (! $this->reinitialisationAutorisee($request)) {
            return redirect()->route('mot-de-passe-oublie')
                ->withErrors(['email' => 'Vérifiez d’abord le code envoyé par e-mail.']);
        }

        return view('auth.nouveau-mot-de-passe', ['titre' => 'Créer un nouveau mot de passe']);
    }

    public function changerMotDePasse(Request $request): RedirectResponse
    {
        $autorisation = $this->reinitialisationAutorisee($request);

        if (! $autorisation) {
            $request->session()->forget(self::CLE_SESSION.'.autorise');

            return redirect()->route('mot-de-passe-oublie')
                ->withErrors(['email' => 'Vérifiez d’abord le code envoyé par e-mail.']);
        }

        $data = $request->validate([
            'mot_de_passe' => ['required', 'string', 'min:8', 'confirmed:mot_de_passe_confirmation'],
        ]);
        $modele = self::COMPTES[$autorisation['type']] ?? null;
        $compte = $modele ? $modele::query()->find($autorisation['id']) : null;

        if (! $compte) {
            $request->session()->forget(self::CLE_SESSION.'.autorise');

            return redirect()->route('connexion')
                ->withErrors(['email' => 'Le compte associé à cette demande est introuvable.']);
        }

        $compte->forceFill([
            'mot_de_passe_hash' => Hash::make($data['mot_de_passe']),
        ])->save();

        $request->session()->forget(self::CLE_SESSION.'.autorise');

        return redirect()->route('connexion')
            ->with('succes', 'Votre mot de passe a été modifié. Vous pouvez maintenant vous connecter.');
    }

    private function reinitialisationAutorisee(Request $request): ?array
    {
        $autorisation = $request->session()->get(self::CLE_SESSION.'.autorise');

        if (! is_array($autorisation) || now()->timestamp > ($autorisation['expire'] ?? 0)) {
            return null;
        }

        return $autorisation;
    }

    private function masquerEmail(string $email): string
    {
        [$nom, $domaine] = explode('@', $email, 2);

        return Str::substr($nom, 0, 1).str_repeat('•', min(max(Str::length($nom) - 1, 3), 8)).'@'.$domaine;
    }
}

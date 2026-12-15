<?php

namespace App\Services;

use App\Mail\CodeConnexionMail;
use App\Models\Administrateur;
use App\Models\Client;
use App\Models\Partenaire;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

/**
 * Génération et vérification du code de connexion (BF-04, BF-50)
 * Le code (6 chiffres) est gardé haché dans la session, expire après 10 minutes
 * et n'accepte que 5 essais. Il sert une seule fois : la session est effacée après la connexion.
 * Propriétaire : Ilyass
 */
class DeuxFacteurs
{
    private const DUREE_MINUTES = 10;
    private const ESSAIS_MAX = 5;

    /** Type de compte (garde) → modèle */
    private const COMPTES = [
        'client'     => Client::class,
        'partenaire' => Partenaire::class,
        'admin'      => Administrateur::class,
    ];

    /**
     * Crée un nouveau code, le garde (haché) dans la session et l'envoie par email.
     * Retourne false si l'email n'a pas pu partir : rien n'est gardé dans la session.
     */
    public static function envoyer(string $garde, int $id, string $email): bool
    {
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        session()->put('2fa', [
            'garde'     => $garde,
            'id'        => $id,
            'code_hash' => Hash::make($code),
            'expire'    => now()->addMinutes(self::DUREE_MINUTES)->timestamp,
            'essais'    => 0,
        ]);

        // Email mis en forme : resources/views/emails/code-connexion.blade.php
        try {
            Mail::to($email)->send(new CodeConnexionMail([
                'code'    => $code,
                'minutes' => self::DUREE_MINUTES,
            ]));
        } catch (Throwable $erreur) {
            report($erreur);              // détail dans storage/logs/laravel.log
            self::effacer();

            return false;
        }

        return true;
    }

    /** Renvoie un nouveau code au même compte (l'ancien code ne marche plus). */
    public static function renvoyer(): bool
    {
        $compte = self::compte();

        if (! $compte) {
            self::effacer();

            return false;
        }

        return self::envoyer(session('2fa.garde'), $compte->getKey(), $compte->email);
    }

    public static function enAttente(): bool
    {
        return session()->has('2fa');
    }

    public static function donnees(): ?array
    {
        return session('2fa');
    }

    public static function effacer(): void
    {
        session()->forget('2fa');
    }

    /** Le compte qui attend son code (null s'il n'existe plus) */
    public static function compte(): ?Model
    {
        $info = session('2fa');
        $modele = self::COMPTES[$info['garde'] ?? ''] ?? null;

        return $modele ? $modele::find($info['id']) : null;
    }

    /** Email du compte, en partie masqué pour l'affichage : mehdi@gmail.com → m•••@gmail.com */
    public static function emailMasque(): ?string
    {
        $email = self::compte()?->email;

        if (! $email || ! str_contains($email, '@')) {
            return null;
        }

        [$nom, $domaine] = explode('@', $email, 2);

        return Str::substr($nom, 0, 1) . '•••@' . $domaine;
    }

    public static function verifier(string $code): string
    {
        $info = session('2fa');

        if (! $info) {
            return 'aucune';
        }
        if (now()->timestamp > $info['expire']) {
            return 'expire';
        }
        if ($info['essais'] >= self::ESSAIS_MAX) {
            return 'trop_d_essais';
        }
        if (Hash::check($code, $info['code_hash'])) {
            return 'ok';
        }

        $info['essais']++;
        session()->put('2fa', $info);

        return 'invalide';
    }
}

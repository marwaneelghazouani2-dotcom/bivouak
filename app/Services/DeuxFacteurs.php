<?php

namespace App\Services;

use App\Mail\CodeConnexionMail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

/**
 * Génération et vérification du code de connexion (BF-04, BF-50)
 * Propriétaire : Ilyass
 */
class DeuxFacteurs
{
    private const DUREE_MINUTES = 10;
    private const ESSAIS_MAX = 5;
    public static function envoyer(string $garde, int $id, string $email): void
    {
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        session()->put('2fa', [
            'garde'     => $garde,
            'id'        => $id,
            'code_hash' => Hash::make($code),
            'expire'    => now()->addMinutes(self::DUREE_MINUTES)->timestamp,
            'essais'    => 0,
        ]);

        // Email mis en forme : resources/views/emails/code-connexion.blade.php (visible dans Mailpit)
        Mail::to($email)->send(new CodeConnexionMail([
            'code'    => $code,
            'minutes' => self::DUREE_MINUTES,
        ]));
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
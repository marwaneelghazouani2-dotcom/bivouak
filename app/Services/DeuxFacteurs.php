<?php

namespace App\Services;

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

        Mail::raw(
            "Votre code de connexion Bivouak : $code\nValable " . self::DUREE_MINUTES . " minutes.",
            function ($message) use ($email) {
                $message->to($email)->subject('Code de connexion Bivouak');
            }
        );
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


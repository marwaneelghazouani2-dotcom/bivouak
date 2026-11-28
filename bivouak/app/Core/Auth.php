<?php
namespace App\Core;

/**
 * Compte connecté et contrôle d'accès par rôle (section 9, RG12).
 * La session est remplie par Auth\ConnexionController après la 2FA.
 */
class Auth
{
    /** @return array|null ['id' => ..., 'type' => 'client'|'partenaire'|'admin', 'surnom' => ...] */
    public static function compte(): ?array
    {
        return $_SESSION['compte'] ?? null;
    }

    public static function aLeRole(string $type): bool
    {
        return (self::compte()['type'] ?? null) === $type;
    }

    public static function connecter(array $compte): void
    {
        session_regenerate_id(true);
        $_SESSION['compte'] = $compte;
    }

    public static function deconnecter(): void
    {
        $_SESSION = [];
        session_destroy();
    }
}

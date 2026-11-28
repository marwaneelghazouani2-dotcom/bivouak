<?php
/**
 * Fonctions utilitaires disponibles partout (vues comprises).
 */

/** Construit une URL qui fonctionne aussi dans un sous-dossier (XAMPP). */
function url(string $path = '/'): string
{
    $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
    return $base . '/' . ltrim($path, '/');
}

/** Échappe une valeur avant affichage (protection XSS, section 9). */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

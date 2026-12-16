<?php

namespace App\Services;

/**
 * Points de la carte Leaflet sans adresse exacte (BF-07, RG24)
 * Propriétaire : Lina
 */
class Carte
{
    /** Points publics arrondis pour ne jamais exposer les coordonnées exactes. */
    public function points(iterable $annonces): array
    {
        $points = [];

        foreach ($annonces as $annonce) {
            if (!isset($annonce->latitude, $annonce->longitude)
                || !is_numeric($annonce->latitude)
                || !is_numeric($annonce->longitude)) {
                continue;
            }

            $points[] = [
                'id_annonce' => (int) $annonce->id_annonce,
                'titre'      => (string) $annonce->titre,
                'ville'      => (string) $annonce->ville,
                'latitude'   => round((float) $annonce->latitude, 2),
                'longitude'  => round((float) $annonce->longitude, 2),
            ];
        }

        return $points;
    }
}

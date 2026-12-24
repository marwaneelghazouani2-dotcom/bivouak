<?php

namespace App\Services;

use App\Models\Facture;
use App\Models\Reservation;
use Dompdf\Dompdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Factures PDF après la location (BF-48).
 * Le PDF est gardé sur le disque « public » (volume persistant en ligne), sous un nom aléatoire
 * impossible à deviner. Il n'est donné qu'au client, au partenaire de l'annonce ou à l'administrateur
 * (voir FactureController).
 * Propriétaire : Lamiae
 */
class Factures
{
    private const DOSSIER = 'factures';

    /** Facture d'une location terminée : créée (numéro + PDF) si elle n'existe pas encore. */
    public static function pourReservation(Reservation $reservation): Facture
    {
        $facture = $reservation->facture()->first();
        if ($facture) {
            return $facture;
        }

        $numero = 'BV-' . now()->format('Y') . '-' . str_pad((string) $reservation->id_reservation, 6, '0', STR_PAD_LEFT);
        $chemin = self::enregistrer(self::pdf($reservation, $numero));

        return Facture::query()->create([
            'id_reservation' => $reservation->id_reservation,
            'numero'         => $numero,
            'date_emission'  => now()->toDateString(),
            'montant'        => $reservation->montantTotal(),
            'chemin_pdf'     => $chemin,
        ]);
    }

    /**
     * Contenu du PDF : le fichier enregistré (volume « public », ou ancien emplacement sur le disque « local »),
     * ou un PDF refait s'il a disparu.
     */
    public static function contenu(Facture $facture): string
    {
        foreach (['public', 'local'] as $nomDisque) {
            $disque = Storage::disk($nomDisque);
            if ($disque->exists($facture->chemin_pdf)) {
                return $disque->get($facture->chemin_pdf);
            }
        }

        $pdf = self::pdf($facture->reservation, $facture->numero);
        $facture->update(['chemin_pdf' => self::enregistrer($pdf)]);

        return $pdf;
    }

    /** Transforme la vue HTML de la facture en PDF avec Dompdf. */
    public static function pdf(Reservation $reservation, string $numero): string
    {
        $reservation->loadMissing(['client', 'annonce']);

        $html = view('emails.facture', [
            'numero' => $numero,
            'reservation' => $reservation,
        ])->render();

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $dompdf->output();
    }

    /** Nom aléatoire de 40 caractères : le fichier ne peut pas être trouvé en devinant son nom. */
    private static function enregistrer(string $pdf): string
    {
        $chemin = self::DOSSIER . '/' . Str::random(40) . '.pdf';
        Storage::disk('public')->put($chemin, $pdf);

        return $chemin;
    }
}

<?php

namespace App\Console\Commands;

use App\Models\Facture;
use App\Models\Reservation;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Agent spécialisé — Génère les factures PDF après la location (BF-48)
 * Lancer à la main : php artisan agent:factures
 * Propriétaire : Lamiae
 */
class GenererFactures extends Command
{
    protected $signature = 'agent:factures';

    protected $description = 'Génère les factures PDF après la location (BF-48)';

    public function handle(): int
    {
        Storage::disk('public')->makeDirectory('factures');
        $generees = 0;

        $reservations = Reservation::query()
            ->where('statut', Reservation::STATUT_TERMINEE)
            ->get();

        foreach ($reservations as $reservation) {
            if (Facture::query()->where('id_reservation', $reservation->id_reservation)->exists()) {
                continue;
            }

            $client = DB::table('CLIENT')->where('id_client', $reservation->id_client)->first();
            $annonce = DB::table('ANNONCE')->where('id_annonce', $reservation->id_annonce)->first();
            $montant = (float) $reservation->prix_jour_applique *
                (((int) \Illuminate\Support\Carbon::parse($reservation->date_debut)->diffInDays(\Illuminate\Support\Carbon::parse($reservation->date_fin)) + 1))
                + (float) $reservation->frais_livraison;
            $numero = 'BIV-'.now()->format('Y').'-'.str_pad((string) $reservation->id_reservation, 6, '0', STR_PAD_LEFT);
            $nomPdf = 'facture-'.$reservation->id_reservation.'.pdf';
            $chemin = 'factures/'.$nomPdf;

            $pdf = $this->genererPdfSimple(
                'FACTURE '.$numero,
                'Client : '.($client->nom_complet ?? 'Client').'',
                'Objet : '.($annonce->titre ?? 'Location').'',
                'Montant TTC : '.number_format($montant, 2, ',', ' ').' MAD'
            );
            Storage::disk('public')->put($chemin, $pdf);

            Facture::create([
                'id_reservation' => $reservation->id_reservation,
                'numero' => $numero,
                'date_emission' => now()->toDateString(),
                'montant' => $montant,
                'chemin_pdf' => Storage::disk('public')->url($chemin),
            ]);
            $generees++;
        }

        $this->info("$generees facture(s) générée(s).");

        return self::SUCCESS;
    }

    private function genererPdfSimple(string ...$lignes): string
    {
        $escaped = array_map(
            fn (string $ligne) => str_replace(
                ['\\', '(', ')'],
                ['\\\\', '\\(', '\\)'],
                preg_replace('/[^\x20-\x7E]/', '-', $ligne) ?? $ligne
            ),
            $lignes
        );

        $stream = "BT\n/F1 14 Tf\n72 760 Td\n";
        foreach ($escaped as $index => $ligne) {
            if ($index > 0) {
                $stream .= "0 -32 Td\n";
            }
            $stream .= '('.$ligne.") Tj\n";
        }
        $stream .= "ET";

        $objects = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            2 => '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            3 => '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>',
            4 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
            5 => '<< /Length '.strlen($stream).' >>'."\nstream\n".$stream."\nendstream",
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $number => $object) {
            $offsets[$number] = strlen($pdf);
            $pdf .= $number." 0 obj\n".$object."\nendobj\n";
        }

        $xref = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n";
        $pdf .= "0000000000 65535 f \n";
        for ($number = 1; $number <= count($objects); $number++) {
            $pdf .= str_pad((string) $offsets[$number], 10, '0', STR_PAD_LEFT)." 00000 n \n";
        }
        $pdf .= "trailer\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\n";
        $pdf .= "startxref\n".$xref."\n%%EOF";

        return $pdf;
    }
}

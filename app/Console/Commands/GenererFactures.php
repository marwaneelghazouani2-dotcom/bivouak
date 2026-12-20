<?php

namespace App\Console\Commands;

use App\Models\Facture;
use App\Models\Reservation;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Dompdf\Dompdf;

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
        $generes = 0;
        $dossier = Storage::disk('local')->path('factures');
        if (! is_dir($dossier)) {
            mkdir($dossier, 0755, true);
        }

        Reservation::query()
            ->where('statut', Reservation::STATUT_TERMINEE)
            ->with(['client', 'annonce.partenaire'])
            ->whereDoesntHave('facture')
            ->chunkById(100, function ($reservations) use (&$generes, $dossier) {
                foreach ($reservations as $reservation) {
                    $numero = 'BV-' . now()->format('Y') . '-' . str_pad((string) $reservation->id_reservation, 6, '0', STR_PAD_LEFT);
                    $fichier = 'facture-' . $numero . '.pdf';

                    $html = view('emails.facture', [
                        'numero' => $numero,
                        'reservation' => $reservation,
                    ])->render();

                    $dompdf = new Dompdf();
                    $dompdf->loadHtml($html);
                    $dompdf->setPaper('A4', 'portrait');
                    $dompdf->render();
                    file_put_contents($dossier . DIRECTORY_SEPARATOR . $fichier, $dompdf->output());

                    Facture::query()->create([
                        'id_reservation' => $reservation->id_reservation,
                        'numero' => $numero,
                        'date_emission' => now()->toDateString(),
                        'montant' => $reservation->montantTotal(),
                        'chemin_pdf' => 'factures/' . $fichier,
                    ]);
                    $generes++;
                }
            }, 'id_reservation');

        $this->info("{$generes} facture(s) générée(s).");
        return self::SUCCESS;
    }
}

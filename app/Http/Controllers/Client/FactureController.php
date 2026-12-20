<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Facture;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FactureController extends Controller
{
    public function index(): View
    {
        return view('client.factures', [
            'titre' => 'Mes factures',
            'factures' => Facture::query()
                ->whereHas('reservation', fn ($query) => $query->where('id_client', auth('client')->id()))
                ->with('reservation.annonce')
                ->orderByDesc('date_emission')
                ->get(),
        ]);
    }

    public function telecharger(string $id): StreamedResponse
    {
        $facture = Facture::query()
            ->whereHas('reservation', fn ($query) => $query->where('id_client', auth('client')->id()))
            ->findOrFail($id);
        /** @var FilesystemAdapter $disque */
        $disque = Storage::disk('local');

        abort_unless(
            preg_match('/\Afactures\/[A-Za-z0-9._-]+\.pdf\z/', $facture->chemin_pdf) === 1,
            404,
            'Facture introuvable.'
        );

        abort_unless($disque->exists($facture->chemin_pdf), 404, 'Facture introuvable.');

        return $disque->download(
            $facture->chemin_pdf,
            basename($facture->chemin_pdf),
            ['Content-Type' => 'application/pdf']
        );
    }
}

<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Facture;
use App\Services\Factures;
use Illuminate\Http\Response;
use Illuminate\View\View;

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

    /**
     * GET /client/factures/{id}/telecharger — le PDF d'une facture du client connecté (404 sinon).
     * Le contenu vient du service Factures : fichier sur le volume persistant, ou PDF refait s'il a disparu.
     */
    public function telecharger(string $id): Response
    {
        $facture = Facture::query()
            ->whereHas('reservation', fn ($query) => $query->where('id_client', auth('client')->id()))
            ->with('reservation')
            ->findOrFail($id);

        return response(Factures::contenu($facture), 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="facture-' . $facture->numero . '.pdf"',
        ]);
    }
}

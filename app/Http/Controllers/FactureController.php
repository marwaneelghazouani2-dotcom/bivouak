<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Services\Factures;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

/**
 * BF-48 · Télécharger la facture PDF d'une location terminée.
 * Seuls le client de la réservation, le partenaire de l'annonce et l'administrateur y ont accès :
 * pour tous les autres, la facture « n'existe pas » (404).
 * Propriétaire : Lamiae
 */
class FactureController extends Controller
{
    /** GET /factures/{idReservation} — Facture PDF */
    public function telecharger(string $idReservation): Response
    {
        $reservation = Reservation::with(['client', 'annonce'])->find((int) $idReservation);

        abort_unless(
            $reservation
                && $reservation->statut === Reservation::STATUT_TERMINEE
                && $this->autorise($reservation),
            404
        );

        $facture = Factures::pourReservation($reservation);

        return response(Factures::contenu($facture), 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="facture-' . $facture->numero . '.pdf"',
        ]);
    }

    private function autorise(Reservation $reservation): bool
    {
        $client = Auth::guard('client')->id();
        $partenaire = Auth::guard('partenaire')->id();

        return Auth::guard('admin')->check()
            || ($client !== null && (int) $reservation->id_client === (int) $client)
            || ($partenaire !== null && (int) $reservation->annonce?->id_partenaire === (int) $partenaire);
    }
}

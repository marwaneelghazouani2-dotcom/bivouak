<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Favori;
use App\Models\Message;
use App\Models\Notification;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\View\View;

/**
 * Tableau de bord du client : prochaine sortie, compteurs et raccourcis.
 * Lit les données des autres parties (réservations, favoris) sans modifier leurs fichiers.
 * Propriétaire : Marouane
 */
class TableauBordController extends Controller
{
    /** Statuts d'une réservation encore à venir ou en cours */
    private const STATUTS_ACTIFS = [
        Reservation::STATUT_EN_ATTENTE,
        Reservation::STATUT_CONFIRMEE,
        Reservation::STATUT_EN_COURS,
    ];

    /** Libellés affichés (la base n'a pas d'accents dans les statuts) */
    private const LIBELLES = [
        Reservation::STATUT_EN_ATTENTE => 'En attente',
        Reservation::STATUT_CONFIRMEE => 'Confirmée',
        Reservation::STATUT_EN_COURS => 'En cours',
    ];

    /** GET /client — Mon espace */
    public function index(): View
    {
        $client = Client::findOrFail(auth('client')->id());

        // Réservations à venir ou en cours, de la plus proche à la plus lointaine
        $sorties = Reservation::with('annonce')
            ->where('id_client', $client->id_client)
            ->whereIn('statut', self::STATUTS_ACTIFS)
            ->whereDate('date_fin', '>=', today())
            ->orderBy('date_debut')
            ->get();

        $compteurs = [
            'confirmees' => $sorties->whereIn('statut', [Reservation::STATUT_CONFIRMEE, Reservation::STATUT_EN_COURS])->count(),
            'en_attente' => $sorties->where('statut', Reservation::STATUT_EN_ATTENTE)->count(),
            'messages' => Message::where('expediteur_type', Message::EXPEDITEUR_PARTENAIRE)
                ->where('lu', false)
                ->whereHas('conversation', fn ($requete) => $requete->where('id_client', $client->id_client))
                ->count(),
            'notifications' => Notification::where('id_client', $client->id_client)->where('lue', false)->count(),
            'favoris' => Favori::where('id_client', $client->id_client)->count(),
        ];

        $prochaine = $sorties->first();

        return view('client.tableau-bord', [
            'titre' => 'Mon espace',
            'client' => $client,
            'prochaine' => $prochaine,
            'joursRestants' => $prochaine ? (int) today()->diffInDays(Carbon::parse($prochaine->date_debut), false) : null,
            'coordonnees' => $this->coordonnees($prochaine),
            'sorties' => $sorties->take(4),
            'compteurs' => $compteurs,
            'libelles' => self::LIBELLES,
        ]);
    }

    /** « 31.63° N · 8.01° O » : les coordonnées de la prochaine sortie, ou celles de Tétouan */
    private function coordonnees(?Reservation $reservation): string
    {
        $lat = $reservation?->annonce?->latitude ?? 35.5785;
        $lng = $reservation?->annonce?->longitude ?? -5.3684;

        return number_format(abs($lat), 2) . '° ' . ($lat >= 0 ? 'N' : 'S') . ' · '
             . number_format(abs($lng), 2) . '° ' . ($lng >= 0 ? 'E' : 'O');
    }
}

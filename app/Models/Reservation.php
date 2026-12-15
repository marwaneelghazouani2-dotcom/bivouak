<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Réservation (RG9 à RG14, cycle de vie 8.1). Montant : vue V_RESERVATION_MONTANT
 * Table : RESERVATION
 * Propriétaire : Ilyass
 */
class Reservation extends Model
{
    protected $table = 'RESERVATION';
    protected $primaryKey = 'id_reservation';
    public $timestamps = false;

    public const STATUT_EN_ATTENTE = 'En attente';
    public const STATUT_CONFIRMEE = 'Confirmee';
    public const STATUT_EN_COURS = 'En cours';
    public const STATUT_TERMINEE = 'Terminee';
    public const STATUT_REFUSEE = 'Refusee';
    public const STATUT_ANNULEE = 'Annulee';

    /** Libellés affichés (la base stocke les statuts sans accent) */
    public const LIBELLES = [
        self::STATUT_EN_ATTENTE => 'En attente',
        self::STATUT_CONFIRMEE  => 'Confirmée',
        self::STATUT_EN_COURS   => 'En cours',
        self::STATUT_TERMINEE   => 'Terminée',
        self::STATUT_REFUSEE    => 'Refusée',
        self::STATUT_ANNULEE    => 'Annulée',
    ];

    /** Le partenaire a 24 h pour accepter ou refuser une demande (remarque du prof) */
    public const DELAI_REPONSE_HEURES = 24;

    protected $fillable = [
        'id_client',
        'id_annonce',
        'date_debut',
        'date_fin',
        'avec_livraison',
        'frais_livraison',
        'prix_jour_applique',
        'statut',
    ];

    /**
     * date_demande est remplie par Laravel (fuseau Africa/Casablanca) et non par MariaDB (UTC),
     * pour que le délai de 24 h soit calculé sur la même heure partout.
     */
    protected static function booted(): void
    {
        static::creating(function (Reservation $reservation) {
            $reservation->date_demande ??= now();
        });
    }

    public function client()
    {
        return $this->belongsTo(Client::class, 'id_client', 'id_client');
    }

    public function annonce()
    {
        return $this->belongsTo(Annonce::class, 'id_annonce', 'id_annonce');
    }

    public function evaluationClient(): HasOne
    {
        return $this->hasOne(EvaluationClient::class, 'id_reservation', 'id_reservation');
    }

    public function evaluationPartenaire(): HasOne
    {
        return $this->hasOne(EvaluationPartenaire::class, 'id_reservation', 'id_reservation');
    }

    public function facture(): HasOne
    {
        return $this->hasOne(Facture::class, 'id_reservation', 'id_reservation');
    }

    /** Nombre de jours loués, premier et dernier jour compris (comme la vue V_RESERVATION_MONTANT) */
    public function nbJours(): int
    {
        return (int) Carbon::parse($this->date_debut)->diffInDays(Carbon::parse($this->date_fin), true) + 1;
    }

    /** Montant total (RG11) : nombre de jours × prix du jour appliqué + frais de livraison */
    public function montantTotal(): float
    {
        return round($this->nbJours() * (float) $this->prix_jour_applique + (float) $this->frais_livraison, 2);
    }

    /**
     * Gains d'un partenaire, pour son tableau de bord (fait par Lina).
     * Une location rapporte quand elle est en cours ou terminée ; une location confirmée est « à venir ».
     * Retour : ['total' => 400.0, 'locations' => 2, 'a_venir' => 160.0, 'par_mois' => ['2027-01' => 400.0, ...]]
     */
    public static function gainsPartenaire(int $idPartenaire): array
    {
        // Les réservations des annonces de ce partenaire qui comptent pour l'argent
        $reservations = self::whereHas('annonce', function ($requete) use ($idPartenaire) {
                $requete->where('id_partenaire', $idPartenaire);
            })
            ->whereIn('statut', [self::STATUT_CONFIRMEE, self::STATUT_EN_COURS, self::STATUT_TERMINEE])
            ->get();

        $gagnees = $reservations->whereIn('statut', [self::STATUT_EN_COURS, self::STATUT_TERMINEE]);
        $aVenir = $reservations->where('statut', self::STATUT_CONFIRMEE);

        // Gains par mois de début de location, du plus ancien au plus récent
        $parMois = $gagnees
            ->groupBy(fn (Reservation $r) => Carbon::parse($r->date_debut)->format('Y-m'))
            ->map(fn ($groupe) => round($groupe->sum(fn (Reservation $r) => $r->montantTotal()), 2))
            ->sortKeys()
            ->all();

        return [
            'total'     => round($gagnees->sum(fn (Reservation $r) => $r->montantTotal()), 2),
            'locations' => $gagnees->count(),
            'a_venir'   => round($aVenir->sum(fn (Reservation $r) => $r->montantTotal()), 2),
            'par_mois'  => $parMois,
        ];
    }

    /** Date limite de réponse du partenaire : 24 h après la demande, et au plus tard le jour du début */
    public function limiteReponse(): Carbon
    {
        $limite = Carbon::parse($this->date_demande)->addHours(self::DELAI_REPONSE_HEURES);
        $debut = Carbon::parse($this->date_debut)->startOfDay();

        return $limite->lt($debut) ? $limite : $debut;
    }

    /** Statut avec accents, pour l'affichage */
    public function libelleStatut(): string
    {
        return self::LIBELLES[$this->statut] ?? $this->statut;
    }

    /**
     * Le client peut-il encore annuler ? (cycle de vie 8.1 : « annulée avant la location »)
     * Une demande en attente : oui. Une réservation confirmée : seulement avant le premier jour.
     */
    public function peutEtreAnnulee(): bool
    {
        if ($this->statut === self::STATUT_EN_ATTENTE) {
            return true;
        }

        return $this->statut === self::STATUT_CONFIRMEE
            && Carbon::parse($this->date_debut)->startOfDay()->gt(today());
    }
}
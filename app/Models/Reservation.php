<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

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

    public function client()
    {
        return $this->belongsTo(Client::class, 'id_client', 'id_client');
    }

    public function annonce()
    {
        return $this->belongsTo(Annonce::class, 'id_annonce', 'id_annonce');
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

    /** Statut avec accents, pour l'affichage */
    public function libelleStatut(): string
    {
        return self::LIBELLES[$this->statut] ?? $this->statut;
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Annonce (section 5.3, RG4 a RG7, cycle de vie 8.2).
 * Recherche : vue V_ANNONCE_VISIBLE
 * Table : ANNONCE
 * Proprietaire : Taha
 */
class Annonce extends Model
{
    protected $table = 'ANNONCE';

    protected $primaryKey = 'id_annonce';

    public $timestamps = false;

    /**
     * Conversion automatique des types de donnees.
     */
    protected $casts = [
        'date_debut_dispo' => 'date',
        'date_fin_dispo' => 'date',
        'livraison_possible' => 'boolean',
    ];

    /**
     * Statuts possibles d'une annonce.
     */
    public const STATUT_ACTIVE = 'Active';
    public const STATUT_ARCHIVEE = 'Archivee';
    public const STATUT_SUPPRIMEE = 'Supprimee';

    /**
     * Libelles affiches avec accents.
     * La base stocke les statuts sans accents.
     */
    public const LIBELLES = [
        self::STATUT_ACTIVE => 'Active',
        self::STATUT_ARCHIVEE => 'Archivée',
        self::STATUT_SUPPRIMEE => 'Supprimée',
    ];

    /**
     * Retourner le libelle du statut.
     */
    public function libelleStatut(): string
    {
        return self::LIBELLES[$this->statut] ?? $this->statut;
    }

    /**
     * Champs autorises pour la creation et la modification.
     */
    protected $fillable = [
        'id_partenaire',
        'id_categorie',
        'titre',
        'description',
        'prix_jour',
        'ville',
        'latitude',
        'longitude',
        'adresse_exacte',
        'date_debut_dispo',
        'date_fin_dispo',
        'livraison_possible',
        'zone_livraison',
        'tarif_livraison',
    ];

    /**
     * Partenaire proprietaire de l'annonce.
     */
    public function partenaire()
    {
        return $this->belongsTo(
            Partenaire::class,
            'id_partenaire',
            'id_partenaire'
        );
    }

    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class, 'id_categorie', 'id_categorie');
    }

    /**
     * Photos de l'annonce.
     */
    public function photos()
    {
        return $this->hasMany(
            Photo::class,
            'id_annonce',
            'id_annonce'
        );
    }

    /**
     * Options Premium de l'annonce.
     */
    public function optionsPremium(): HasMany
    {
        return $this->hasMany(
            OptionPremium::class,
            'id_annonce',
            'id_annonce'
        );
    }

    /**
     * Periodes d'indisponibilite de l'annonce.
     */
    public function periodesIndisponibles(): HasMany
    {
        return $this->hasMany(
            PeriodeIndisponible::class,
            'id_annonce',
            'id_annonce'
        );
    }
}

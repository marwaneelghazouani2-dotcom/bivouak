<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * Compte partenaire (RG2, RG3)
 * Table : PARTENAIRE
 * Propriétaire : Ilyass
 */
class Partenaire extends Authenticatable
{
    protected $table = 'PARTENAIRE';
    protected $primaryKey = 'id_partenaire';
    public $timestamps = false;

    // Colonne du mot de passe dans la base (au lieu de « password »)
    protected $authPasswordName = 'mot_de_passe_hash';

    // Pas de colonne « remember_token » : la case « Se souvenir de moi » est désactivée
    protected $rememberTokenName = '';

    protected $hidden = ['mot_de_passe_hash', 'secret_2fa'];

    public const STATUT_ACTIF = 'actif';
    public const STATUT_BLOQUE = 'bloque';
       protected $fillable = [
        'surnom',
        'email',
        'mot_de_passe_hash',
        'nom_complet',
        'telephone',
        'adresse',
    ];
}

<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * Compte client (RG2, RG3)
 * Table : CLIENT
 * Propriétaire : Ilyass
 */
class Client extends Authenticatable
{
    protected $table = 'CLIENT';
    protected $primaryKey = 'id_client';
    public $timestamps = false;

    // Colonne du mot de passe dans la base (au lieu de « password »)
    protected $authPasswordName = 'mot_de_passe_hash';

    // Pas de colonne « remember_token » : la case « Se souvenir de moi » est désactivée
    protected $rememberTokenName = '';

    protected $hidden = ['mot_de_passe_hash', 'secret_2fa'];

    public const STATUT_ACTIF = 'actif';
    public const STATUT_BLOQUE = 'bloque';
       protected $fillable = [
    'surnom', 'nom_complet', 'email', 'telephone', 'adresse',
    'mot_de_passe_hash',   
];
}

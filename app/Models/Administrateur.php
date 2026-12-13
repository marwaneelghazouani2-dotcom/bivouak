<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * Compte administrateur (BF-50)
 * Table : ADMINISTRATEUR
 * Propriétaire : Ilyass
 */
class Administrateur extends Authenticatable
{
    protected $table = 'ADMINISTRATEUR';
    protected $primaryKey = 'id_admin';
    public $timestamps = false;

    // Colonne du mot de passe dans la base (au lieu de « password »)
    protected $authPasswordName = 'mot_de_passe_hash';

    // Pas de colonne « remember_token » : la case « Se souvenir de moi » est désactivée
    protected $rememberTokenName = '';

    // Les comptes administrateur sont créés par le script SQL : seuls ces champs sont modifiables
    protected $fillable = ['email', 'mot_de_passe_hash', 'nom_complet'];

    protected $hidden = ['mot_de_passe_hash', 'secret_2fa'];
}
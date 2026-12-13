<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Annonce en favori (BF-15, clé composée id_client + id_annonce)
 * Table : FAVORI
 * Propriétaire : Lina
 */
class Favori extends Model
{
    protected $table = 'FAVORI';
    // Clé primaire composée : Eloquent ne la gère pas, utiliser where(...) pour lire et modifier
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = ['id_client', 'id_annonce'];

    public function client()
    {
        return $this->belongsTo(Client::class, 'id_client', 'id_client');
    }

    public function annonce()
    {
        return $this->belongsTo(Annonce::class, 'id_annonce', 'id_annonce');
    }
}

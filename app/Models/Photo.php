<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Photos d'une annonce (clé composée id_annonce + num_photo)
 * Table : PHOTO
 * Propriétaire : Taha
 */
class Photo extends Model
{
    protected $table = 'PHOTO';
    // Clé primaire composée : Eloquent ne la gère pas, utiliser where(...) pour lire et modifier
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;

        protected $fillable = [
        'id_annonce',
        'num_photo',
        'url',
        'est_principale',
    ];

    public function annonce()
    {
        return $this->belongsTo(Annonce::class, 'id_annonce', 'id_annonce');
    }
}

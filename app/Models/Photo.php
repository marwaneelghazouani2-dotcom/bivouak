<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Photos d'une annonce (clé composée id_annonce + num_photo)
 * Table : PHOTO
 * Propriétaire : Taha
 */
class Photo extends Model
{
    protected $table = 'PHOTO';

    // Eloquent ne gère pas nativement les clés primaires composées.
    protected $primaryKey = null;

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'id_annonce',
        'num_photo',
        'url',
        'est_principale',
    ];

    protected $casts = [
        'id_annonce' => 'integer',
        'num_photo' => 'integer',
        'est_principale' => 'boolean',
    ];

    public function annonce(): BelongsTo
    {
        return $this->belongsTo(
            Annonce::class,
            'id_annonce',
            'id_annonce'
        );
    }
}

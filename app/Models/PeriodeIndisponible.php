<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Dates bloquées par le partenaire (BF-30)
 * Table : PERIODE_INDISPONIBLE
 * Propriétaire : Taha
 */
class PeriodeIndisponible extends Model
{
    protected $table = 'PERIODE_INDISPONIBLE';

    protected $primaryKey = 'id_periode';

    public $timestamps = false;

    protected $fillable = [
        'id_annonce',
        'date_debut',
        'date_fin',
        'motif',
    ];

    protected $casts = [
        'id_annonce' => 'integer',
        'date_debut' => 'date',
        'date_fin' => 'date',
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

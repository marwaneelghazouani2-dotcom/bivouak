<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Option premium (BF-25, RG8)
 * Table : OPTION_PREMIUM
 * Proprietaire : Taha
 */
class OptionPremium extends Model
{
    protected $table = 'OPTION_PREMIUM';

    protected $primaryKey = 'id_premium';

    public $timestamps = false;

    public const DUREES_JOURS = [7, 15, 30];

    protected $fillable = [
        'id_annonce',
        'duree_jours',
        'date_debut',
        'date_fin',
    ];

    protected $casts = [
        'id_annonce' => 'integer',
        'duree_jours' => 'integer',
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

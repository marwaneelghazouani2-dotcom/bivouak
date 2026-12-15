<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Facture PDF après la location (BF-48)
 * Table : FACTURE
 * Propriétaire : Lamiae
 */
class Facture extends Model
{
    protected $table = 'FACTURE';
    protected $primaryKey = 'id_facture';
    public $timestamps = false;

    protected $fillable = [
        'id_reservation',
        'numero',
        'date_emission',
        'montant',
        'chemin_pdf',
    ];

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class, 'id_reservation', 'id_reservation');
    }
}

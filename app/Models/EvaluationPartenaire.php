<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Avis du partenaire sur le client (CU12). Note : V_NOTE_CLIENT
 * Table : EVALUATION_PARTENAIRE
 * Propriétaire : Lamiae
 */
class EvaluationPartenaire extends Model
{
    protected $table = 'EVALUATION_PARTENAIRE';

    protected $primaryKey = 'id_eval_partenaire';

    public $timestamps = false;

    public const PUBLICATION_EN_ATTENTE = 'En attente';

    public const PUBLICATION_PUBLIE = 'Publie';

    public const PUBLICATION_MASQUE = 'Masque';

    protected $fillable = [
        'id_reservation',
        'note_client',
        'criteres_client',
        'commentaire',
        'statut_publication',
        'date_publication',
    ];

    protected $casts = [
        'criteres_client' => 'array',
        'date_publication' => 'datetime',
    ];

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class, 'id_reservation', 'id_reservation');
    }
}

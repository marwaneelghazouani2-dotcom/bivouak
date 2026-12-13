<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Avis du client (CU6, RG19 à RG22). Notes : V_NOTE_ANNONCE, V_NOTE_PARTENAIRE
 * Table : EVALUATION_CLIENT
 * Propriétaire : Lamiae
 */
class EvaluationClient extends Model
{
    protected $table = 'EVALUATION_CLIENT';

    protected $primaryKey = 'id_eval_client';

    public $timestamps = false;

    public const PUBLICATION_EN_ATTENTE = 'En attente';

    public const PUBLICATION_PUBLIE = 'Publie';

    public const PUBLICATION_MASQUE = 'Masque';

    protected $fillable = [
        'id_reservation',
        'note_objet',
        'note_partenaire',
        'criteres_objet',
        'criteres_partenaire',
        'commentaire',
        'statut_publication',
        'date_publication',
    ];

    protected $casts = [
        'criteres_objet' => 'array',
        'criteres_partenaire' => 'array',
        'date_publication' => 'datetime',
    ];

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class, 'id_reservation', 'id_reservation');
    }
}

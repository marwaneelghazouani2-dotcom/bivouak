<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Réclamation utilisateur liée à une conversation (BF-55).
 * Propriétaire : Lamiae
 */
class Reclamation extends Model
{
    protected $table = 'RECLAMATION';
    protected $primaryKey = 'id_reclamation';
    public $timestamps = false;

    public const STATUT_NOUVELLE = 'Nouvelle';
    public const STATUT_EN_COURS = 'En cours';
    public const STATUT_TRAITE = 'Traitee';

    protected $fillable = [
        'id_client',
        'id_partenaire',
        'id_conversation',
        'motif',
        'description',
        'statut',
    ];

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class, 'id_conversation', 'id_conversation');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'id_client', 'id_client');
    }

    public function partenaire(): BelongsTo
    {
        return $this->belongsTo(Partenaire::class, 'id_partenaire', 'id_partenaire');
    }
}

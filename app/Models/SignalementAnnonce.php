<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SignalementAnnonce extends Model
{
    protected $table = 'SIGNALEMENT_ANNONCE';
    protected $primaryKey = 'id_signalement';
    public $timestamps = false;

    public const STATUT_NOUVELLE = 'Nouvelle';
    public const STATUT_EN_COURS = 'En cours';
    public const STATUT_TRAITE = 'Traitee';

    public const MOTIFS = SignalementAvis::MOTIFS;

    protected $fillable = [
        'id_annonce',
        'id_client',
        'id_partenaire',
        'motif',
        'description',
        'statut',
    ];

    protected $casts = [
        'date_signalement' => 'datetime',
    ];

    public function annonce(): BelongsTo
    {
        return $this->belongsTo(Annonce::class, 'id_annonce', 'id_annonce');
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

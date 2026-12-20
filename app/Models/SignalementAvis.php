<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SignalementAvis extends Model
{
    protected $table = 'SIGNALEMENT_AVIS';
    protected $primaryKey = 'id_signalement';
    public $timestamps = false;

    public const STATUT_NOUVELLE = 'Nouvelle';
    public const STATUT_EN_COURS = 'En cours';
    public const STATUT_TRAITE = 'Traitee';

    public const MOTIFS = [
        'Contenu offensant',
        'Spam ou publicité',
        'Information inexacte',
        'Autre',
    ];

    protected $fillable = [
        'id_eval_client',
        'id_eval_partenaire',
        'id_client',
        'id_partenaire',
        'motif',
        'description',
        'statut',
    ];

    protected $casts = [
        'date_signalement' => 'datetime',
    ];

    public function evaluationClient(): BelongsTo
    {
        return $this->belongsTo(EvaluationClient::class, 'id_eval_client', 'id_eval_client');
    }

    public function evaluationPartenaire(): BelongsTo
    {
        return $this->belongsTo(EvaluationPartenaire::class, 'id_eval_partenaire', 'id_eval_partenaire');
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

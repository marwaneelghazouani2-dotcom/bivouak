<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Journal des emails de l'agent (section 9, fiabilité)
 * Chaque email envoyé par un agent y laisse une ligne : on sait ce qui est parti, ce qui a échoué,
 * et l'agent s'en sert pour ne jamais envoyer deux fois le même email.
 * Table : JOURNAL_EMAIL
 * Propriétaire : Marouane
 */
class JournalEmail extends Model
{
    protected $table = 'JOURNAL_EMAIL';
    protected $primaryKey = 'id_email';
    public $timestamps = false;

    public const STATUT_ENVOYE = 'envoye';
    public const STATUT_ECHEC = 'echec';
    public const STATUT_EN_ATTENTE = 'en_attente';

    /** Types d'emails des agents de Marouane */
    public const TYPE_INFOS_CLIENT = 'infos_client';                 // CU14, RG16
    public const TYPE_NOTIFICATION_ANNONCE = 'notification_annonce'; // CU17, RG23

    protected $fillable = ['id_reservation', 'destinataire', 'type_email', 'sujet', 'statut_envoi'];

    protected $casts = ['date_envoi' => 'datetime'];

    /** L'email peut concerner une réservation (vide pour les notifications d'annonces). */
    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class, 'id_reservation', 'id_reservation');
    }
}

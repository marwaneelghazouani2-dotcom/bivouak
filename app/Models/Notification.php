<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Notification envoyée à un client (BF-13, BF-45, RG23)
 * Table : NOTIFICATION
 * Propriétaire : Marouane
 */
class Notification extends Model
{
    protected $table = 'NOTIFICATION';
    protected $primaryKey = 'id_notification';
    public $timestamps = false;

    public const TYPE_NOUVELLE_ANNONCE = 'nouvelle_annonce';
    public const TYPE_ANNONCE_MODIFIEE = 'annonce_modifiee';

    protected $fillable = ['id_client', 'id_annonce', 'type', 'contenu', 'lue'];

    protected $casts = ['lue' => 'boolean', 'date_envoi' => 'datetime'];

    /** Une notification est destinée à un client. */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'id_client', 'id_client');
    }

    /** Une notification porte sur une annonce (peut être vide si l'annonce a été supprimée). */
    public function annonce(): BelongsTo
    {
        return $this->belongsTo(Annonce::class, 'id_annonce', 'id_annonce');
    }
}
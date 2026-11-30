<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Conversation entre un client et le partenaire d'une annonce (CU5, BF-11).
 * Le partenaire n'est pas stocké : c'est celui de l'annonce (ANNONCE.id_partenaire).
 * Table : CONVERSATION
 * Propriétaire : Marouane
 */
class Conversation extends Model
{
    protected $table = 'CONVERSATION';
    protected $primaryKey = 'id_conversation';
    public $timestamps = false;

    // Colonnes qu'on a le droit de remplir avec create()
    protected $fillable = ['id_client', 'id_annonce'];

    /** Une conversation a plusieurs messages, du plus ancien au plus récent. */
    public function messages(): HasMany
    {
        // hasMany(modèle lié, clé étrangère dans MESSAGE, clé locale dans CONVERSATION)
        return $this->hasMany(Message::class, 'id_conversation', 'id_conversation')->orderBy('num_message');
    }

    /** Une conversation appartient à un client. */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'id_client', 'id_client');
    }

    /** Une conversation porte sur une annonce (et donc sur son partenaire). */
    public function annonce(): BelongsTo
    {
        return $this->belongsTo(Annonce::class, 'id_annonce', 'id_annonce');
    }
}

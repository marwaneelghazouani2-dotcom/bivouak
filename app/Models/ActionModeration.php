<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Journal des actions de l'administrateur (CU19, CU20)
 * Table : ACTION_MODERATION
 * Propriétaire : Lamiae
 */
class ActionModeration extends Model
{
    protected $table = 'ACTION_MODERATION';
    protected $primaryKey = 'id_action';
    public $timestamps = false;

    protected $fillable = [
        'id_admin',
        'type_action',
        'cible_type',
        'cible_id',
        'motif',
    ];

    public function administrateur()
    {
        return $this->belongsTo(Administrateur::class, 'id_admin', 'id_admin');
    }
}

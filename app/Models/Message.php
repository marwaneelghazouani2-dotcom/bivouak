<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Message d'une conversation (clé composée id_conversation + num_message)
 * Table : MESSAGE
 * Propriétaire : Marouane
 */
class Message extends Model
{
    protected $table = 'MESSAGE';
    // Clé primaire composée : Eloquent ne la gère pas, utiliser where(...) pour lire et modifier
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;

    public const EXPEDITEUR_CLIENT = 'CLIENT';
    public const EXPEDITEUR_PARTENAIRE = 'PARTENAIRE';

    protected $fillable = ['id_conversation', 'num_message', 'contenu', 'expediteur_type', 'lu'];

    protected $casts = ['lu' => 'boolean'];

    /** Un message appartient à une conversation. */
    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class, 'id_conversation', 'id_conversation');
    }

    /**
     * RG15 : vrai si le texte contient un email ou un numéro de téléphone.
     * Méthode statique (cours PHP Objet) : on l'appelle sans objet, Message::contientCoordonnees($texte).
     */
    public static function contientCoordonnees(string $texte): bool
    {
        $email = '/[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/i';
        // au moins 9 chiffres, éventuellement séparés par des espaces, points ou tirets (06 12 34 56 78, +212 6...)
        $telephone = '/(?:\+|00)?\d(?:[\s.\-]?\d){8,}/';

        return preg_match($email, $texte) === 1 || preg_match($telephone, $texte) === 1;
    }
}

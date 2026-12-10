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

    /** Ramène le texte à une forme simple pour déjouer les déguisements (RG15). */
    protected static function normaliser(string $texte): string
    {
        $t = mb_strtolower($texte);
        // Chiffres arabes -> latins
        $t = strtr($t, ['٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
                        '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9']);
        // Chiffres écrits en lettres -> chiffres (« zéro six » -> « 0 6 »)
        $mots = ['zero' => '0', 'zéro' => '0', 'un' => '1', 'one' => '1', 'deux' => '2', 'two' => '2',
                 'trois' => '3', 'three' => '3', 'quatre' => '4', 'four' => '4', 'cinq' => '5', 'five' => '5',
                 'six' => '6', 'sept' => '7', 'seven' => '7', 'huit' => '8', 'eight' => '8', 'neuf' => '9', 'nine' => '9'];
        $t = preg_replace_callback('/\b(' . implode('|', array_keys($mots)) . ')\b/u', fn ($m) => $mots[$m[1]], $t);
        // « [at] / arobase » -> @   et   « [dot] / point » -> .
        $t = preg_replace('/[\[\(\{]\s*(at|arobase)\s*[\]\)\}]|\s+(at|arobase)\s+/u', '@', $t);
        $t = preg_replace('/[\[\(\{]\s*(dot|point)\s*[\]\)\}]|\s+(dot|point)\s+/u', '.', $t);
        return $t;
    }

    /**
     * RG15 : vrai si le texte contient un email, un téléphone, un lien ou une autre application.
     * Méthode statique (cours PHP Objet) : on l'appelle sans objet, Message::contientCoordonnees($texte).
     */
    public static function contientCoordonnees(string $texte): bool
    {
        $t = self::normaliser($texte);
        $colle = preg_replace('/\s+/u', '', $t);   // « m e h d i @ g m a i l . c o m » -> « mehdi@gmail.com »

        $email = '/[a-z0-9._%+-]+\s*@\s*[a-z0-9-]+(\s*\.\s*[a-z0-9-]+)*\s*\.\s*[a-z]{2,}/u';
        $telephone = '/\d(?:[^\da-z]{0,3}\d){8,}/u';     // 9 chiffres ou plus, quels que soient les séparateurs
        $lien = '/(https?:\/\/|www\.|wa\.me|t\.me|\.(com|ma|fr|net|org|me)\b)/u';
        $autreContact = '/\b(whats\s*app|watsap|telegram|instagram|insta|snap(chat)?|facebook|messenger|signal)\b/u';
        $autreContactColle = '/(whatsapp|watsap|telegram|instagram|snapchat|facebook|messenger)/u';

        foreach ([$email, $telephone, $lien, $autreContact] as $motif) {
            if (preg_match($motif, $t) === 1) {
                return true;
            }
        }
        return preg_match($email, $colle) === 1 || preg_match($autreContactColle, $colle) === 1;
    }

    /**
     * Numéro découpé en plusieurs messages (« 06 12 », puis « 34 56 », puis « 78 ») :
     * on recolle les chiffres des derniers messages presque uniquement numériques.
     */
    public static function numeroDecoupe(array $precedents, string $nouveau): bool
    {
        $chiffres = '';
        foreach (array_merge($precedents, [$nouveau]) as $texte) {
            $t = self::normaliser($texte);
            $nbChiffres = preg_match_all('/\d/u', $t);
            $nbLettres = preg_match_all('/\p{L}/u', $t);

            if ($nbChiffres >= 2 && $nbLettres <= 3) {
                $chiffres .= preg_replace('/\D/u', '', $t);   // message « numérique » : on garde ses chiffres
            } elseif ($nbChiffres === 0 && $nbLettres <= 12) {
                continue;                                     // petit message (« ok », « tu es là ? ») : ignoré
            } else {
                $chiffres = '';                               // une vraie phrase coupe la suite
            }
        }
        return strlen($chiffres) >= 9;
    }
}
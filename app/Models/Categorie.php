<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Catégorie d'objets (BF-51, RG4)
 * Table : CATEGORIE
 * Propriétaire : Lamiae
 */
class Categorie extends Model
{
    protected $table = 'CATEGORIE';
    protected $primaryKey = 'id_categorie';
    public $timestamps = false;

    protected $fillable = ['libelle', 'description', 'duree_min', 'duree_max'];

    protected $casts = [
        'duree_min' => 'integer',
        'duree_max' => 'integer',
    ];

    /** Texte affiché : « De 2 à 7 jours », « 3 jour(s) minimum »… ou null si aucune limite */
    public function libelleDuree(): ?string
    {
        $min = $this->duree_min;
        $max = $this->duree_max;

        if ($min && $max) {
            return $min === $max ? "{$min} jour(s) exactement" : "De {$min} à {$max} jours";
        }
        if ($min) {
            return "{$min} jour(s) minimum";
        }
        if ($max) {
            return "{$max} jour(s) maximum";
        }

        return null;
    }

    /** Message d'erreur si le nombre de jours ne respecte pas la durée de la catégorie, sinon null */
    public function erreurDuree(int $jours): ?string
    {
        if ($this->duree_min && $jours < $this->duree_min) {
            return "Pour la catégorie « {$this->libelle} », la location dure au moins {$this->duree_min} jour(s).";
        }
        if ($this->duree_max && $jours > $this->duree_max) {
            return "Pour la catégorie « {$this->libelle} », la location dure au plus {$this->duree_max} jour(s).";
        }

        return null;
    }
}

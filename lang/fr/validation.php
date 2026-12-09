<?php

/*
| Messages d'erreur de validation en français.
| Utilisés automatiquement par $request->validate([...]) car APP_LOCALE=fr.
| Propriétaire : Marouane (socle commun)
*/

return [
    'accepted' => 'Le champ :attribute doit être accepté.',
    'after_or_equal' => 'Le champ :attribute doit être une date postérieure ou égale au :date.',
    'array' => 'Le champ :attribute doit être une liste.',
    'boolean' => 'Le champ :attribute doit être vrai ou faux.',
    'confirmed' => 'La confirmation du champ :attribute ne correspond pas.',
    'date' => 'Le champ :attribute n\'est pas une date valide.',
    'email' => 'Le champ :attribute doit être une adresse email valide.',
    'exists' => 'La valeur choisie pour :attribute est invalide.',
    'gt' => [
        'numeric' => 'Le champ :attribute doit être supérieur à :value.',
    ],
    'image' => 'Le fichier :attribute doit être une image.',
    'in' => 'La valeur choisie pour :attribute est invalide.',
    'integer' => 'Le champ :attribute doit être un nombre entier.',
    'max' => [
        'file' => 'Le fichier :attribute ne doit pas dépasser :max Ko.',
        'numeric' => 'Le champ :attribute ne doit pas dépasser :max.',
        'string' => 'Le champ :attribute ne doit pas dépasser :max caractères.',
    ],
    'mimes' => 'Le fichier :attribute doit être de type : :values.',
    'min' => [
        'numeric' => 'Le champ :attribute doit être au moins :min.',
        'string' => 'Le champ :attribute doit contenir au moins :min caractères.',
    ],
    'numeric' => 'Le champ :attribute doit être un nombre.',
    'required' => 'Le champ :attribute est obligatoire.',
    'required_if' => 'Le champ :attribute est obligatoire quand :other est :value.',
    'string' => 'Le champ :attribute doit être un texte.',
    'unique' => 'Cette valeur de :attribute est déjà utilisée.',

    // Noms des champs affichés dans les messages (« Le champ titre… » → « Le champ prix par jour… »)
    'attributes' => [
        'contenu' => 'message',
        'mot_de_passe' => 'mot de passe',
        'nom_complet' => 'nom complet',
        'telephone' => 'téléphone',
        'prix_jour' => 'prix par jour',
        'date_debut' => 'date de début',
        'date_fin' => 'date de fin',
        'date_debut_dispo' => 'date de début de disponibilité',
        'date_fin_dispo' => 'date de fin de disponibilité',
        'id_categorie' => 'catégorie',
        'id_annonce' => 'annonce',
        'zone_livraison' => 'zone de livraison',
        'tarif_livraison' => 'tarif de livraison',
        'libelle' => 'nom de la catégorie',
        'prix_min' => 'prix minimum',
        'prix_max' => 'prix maximum',
    ],
];

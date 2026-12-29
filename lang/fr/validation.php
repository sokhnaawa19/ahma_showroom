<?php

/*
| Messages d'erreur des formulaires, en français.
*/

return [
    'after_or_equal' => 'La date de fin doit être après la date de début.',
    'date' => 'Cette date n\'est pas valide.',
    'confirmed' => 'Les deux mots de passe ne sont pas identiques.',
    'array' => 'Ce champ n\'est pas valide.',
    'lt' => [
        'numeric' => 'Le prix en promotion doit être inférieur au prix comptant.',
    ],
    'mimetypes' => 'Ce fichier n\'est pas un fichier audio reconnu (MP3, M4A, OGG, WAV, note WhatsApp…).',
    'accepted' => 'Vous devez cocher cette case pour continuer.',
    'email' => 'Cette adresse e-mail n\'est pas valide.',
    'exists' => 'Ce choix n\'est pas valide.',
    'image' => 'Le fichier doit être une image.',
    'in' => 'Ce choix n\'est pas valide.',
    'integer' => 'Ce champ doit être un nombre entier.',
    'mimes' => 'Formats acceptés : :values.',
    'regex' => 'Le format de ce champ n\'est pas valide.',
    'required' => 'Ce champ est obligatoire.',
    'required_unless' => 'Ce champ est obligatoire.',
    'string' => 'Ce champ doit être un texte.',
    'unique' => 'Cette valeur est déjà utilisée.',
    'uploaded' => 'Le fichier n\'a pas pu être envoyé. Vérifiez sa taille.',
    'max' => [
        'numeric' => 'La valeur ne peut pas dépasser :max.',
        'file' => 'Le fichier ne peut pas dépasser :max kilo-octets.',
        'string' => 'Ce texte ne peut pas dépasser :max caractères.',
        'array' => 'Trop d\'éléments (:max maximum).',
    ],
    'min' => [
        'numeric' => 'La valeur doit être d\'au moins :min.',
        'file' => 'Le fichier doit faire au moins :min kilo-octets.',
        'string' => 'Ce texte doit contenir au moins :min caractères.',
        'array' => 'Pas assez d\'éléments (:min minimum).',
    ],

    'custom' => [
        'address' => [
            'required' => 'Indiquez l\'adresse où livrer votre commande.',
            'required_unless' => 'Indiquez l\'adresse où livrer votre commande.',
        ],
        'conditions' => [
            'accepted' => 'Cochez la case pour confirmer que vous avez vérifié votre commande.',
        ],
        'link' => [
            'regex' => 'Le lien doit commencer par / ou par https://',
        ],
        'phone' => [
            'regex' => 'Entrez un numéro de téléphone valide, par exemple 77 000 00 00.',
            'unique' => 'Un compte existe déjà avec ce numéro. Connectez-vous.',
        ],
        'code' => [
            'regex' => 'Le code ne peut contenir que des lettres, des chiffres et des tirets.',
        ],
    ],

    'attributes' => [],
];

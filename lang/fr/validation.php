<?php

return [

    'accepted' => 'Vous devez accepter ce champ : :attribute.',
    'after' => 'Le champ :attribute doit être une date postérieure au :date.',
    'after_or_equal' => 'Le champ :attribute doit être une date égale ou postérieure au :date.',
    'array' => 'Le champ :attribute doit être une liste.',
    'between' => [
        'numeric' => 'Le champ :attribute doit être compris entre :min et :max.',
        'string' => 'Le champ :attribute doit contenir entre :min et :max caractères.',
    ],
    'boolean' => 'Le champ :attribute doit être vrai ou faux.',
    'confirmed' => 'La confirmation du champ :attribute ne correspond pas.',
    'date' => 'Le champ :attribute n\'est pas une date valide.',
    'email' => 'Le champ :attribute doit être une adresse e-mail valide.',
    'exists' => 'La valeur sélectionnée pour :attribute est invalide.',
    'in' => 'La valeur sélectionnée pour :attribute est invalide.',
    'integer' => 'Le champ :attribute doit être un nombre entier.',
    'max' => [
        'array' => 'Le champ :attribute ne doit pas contenir plus de :max éléments.',
        'file' => 'Le fichier :attribute ne doit pas dépasser :max Ko.',
        'numeric' => 'Le champ :attribute ne doit pas être supérieur à :max.',
        'string' => 'Le champ :attribute ne doit pas dépasser :max caractères.',
    ],
    'min' => [
        'array' => 'Le champ :attribute doit contenir au moins :min éléments.',
        'file' => 'Le fichier :attribute doit faire au moins :min Ko.',
        'numeric' => 'Le champ :attribute doit être au moins égal à :min.',
        'string' => 'Le champ :attribute doit contenir au moins :min caractères.',
    ],
    'numeric' => 'Le champ :attribute doit être un nombre.',
    'regex' => 'Le format du champ :attribute est invalide.',
    'required' => 'Le champ :attribute est obligatoire.',
    'required_if' => 'Le champ :attribute est obligatoire.',
    'string' => 'Le champ :attribute doit être un texte.',
    'unique' => 'Cette valeur de :attribute est déjà utilisée.',

    'custom' => [
        'date_aller' => ['after_or_equal' => 'La date aller ne peut pas être dans le passé.'],
        'date_retour' => [
            'after_or_equal' => 'La date retour doit être postérieure ou égale à la date aller.',
            'required_if' => 'La date retour est obligatoire pour un aller-retour.',
        ],
        'date_voyage' => ['after_or_equal' => 'La date de voyage ne peut pas être dans le passé.'],
        'consent' => ['accepted' => "Merci d'accepter l'utilisation de vos informations pour traiter votre demande."],
    ],

    'attributes' => [
        'full_name' => 'nom complet',
        'email' => 'e-mail',
        'phone' => 'téléphone',
        'message' => 'message',
        'service_type' => 'service',
        'consent' => 'consentement',
        'depart' => 'ville de départ',
        'destination' => 'destination',
        'date_aller' => 'date aller',
        'date_retour' => 'date retour',
        'passagers' => 'passagers',
        'type_trajet' => 'type de trajet',
        'residence' => 'pays de résidence',
        'date_voyage' => 'date de voyage',
        'voyageurs' => 'nombre de voyageurs',
        'type_demande' => 'type de demande',
        'objectif' => 'objectif',
        'disponibilites' => 'disponibilités',
        'projet' => 'projet',
        'name' => 'nom',
        'password' => 'mot de passe',
    ],

];

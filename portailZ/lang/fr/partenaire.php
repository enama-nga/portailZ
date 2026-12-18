<?php

return [
    'edit_title' => 'Modifier le partenaire',
    'new_title' => 'Nouveau partenaire',
    'close' => 'Fermer',
    'name' => 'Nom',
    'name_placeholder' => 'Entrez le nom...',
    'description' => 'Description',
    'description_placeholder' => 'Entrez la description...',
    'sector' => 'Secteur',
    'sector_placeholder' => 'Entrez le secteur...',
    'status' => 'Statut',
    'status_placeholder' => 'Entrez le statut...',
    'focal_points' => 'Points focaux',
    'focal_points_placeholder' => 'Entrez les points focaux...',
    'cancel' => 'Annuler',
    'save' => 'Enregistrer',
    'update' => 'Mettre à jour',
    'saving' => 'Enregistrement...',
    'title' => 'Partenaires',
    'subtitle' => 'Gestion des partenaires',
    'new' => 'Nouveau',
    
    'messages' => [
        'deleted_success' => 'Partenaire supprimé avec succès.',
        'updated_success' => 'Partenaire mis à jour avec succès.',
        'created_success' => 'Partenaire créé avec succès.',
        'unexpected_error' => 'Une erreur inattendue est survenue.',

        // Règles de validation
        'nom_required' => 'Le nom du partenaire est obligatoire.',
        'nom_min' => 'Le nom du partenaire doit contenir au moins :min caractères.',
        'nom_unique' => 'Ce nom de partenaire existe déjà.',
        'description_max' => 'La description ne doit pas dépasser :max caractères.',
        'secteur_required' => 'Le secteur est obligatoire.',
        'secteur_max' => 'Le secteur ne doit pas dépasser :max caractères.',
        'status_required' => 'Le statut est obligatoire.',
        'status_max' => 'Le statut ne doit pas dépasser :max caractères.',
        'pointsfocaux_max' => 'Les points focaux ne doivent pas dépasser :max caractères.',
    ],

    'attributes' => [
        'nom' => 'nom',
        'description' => 'description',
        'secteur' => 'secteur',
        'status' => 'statut',
        'pointsfocaux' => 'points focaux',
    ],
];

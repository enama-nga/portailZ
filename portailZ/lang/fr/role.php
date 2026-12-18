<?php

return [
    'edit_title' => 'Modifier le rôle',
    'new_title' => 'Nouveau rôle',
    'close' => 'Fermer',
    'name' => 'Nom',
    'name_placeholder' => 'Entrez le nom...',
    'description' => 'Description',
    'description_placeholder' => 'Entrez la description...',
    'cancel' => 'Annuler',
    'update' => 'Mettre à jour',
    'save' => 'Enregistrer',
    'saving' => 'Enregistrement...',
    'title' => 'Rôles',
    'subtitle' => 'Gestion des rôles',
    'new' => 'Nouveau',

    'messages' => [
        'deleted_success' => 'Rôle supprimé avec succès.',
        'updated_success' => 'Rôle mis à jour avec succès.',
        'created_success' => 'Rôle créé avec succès.',
        'unexpected_error' => 'Une erreur inattendue est survenue.',

        // Règles de validation
        'nom_required' => 'Le nom du rôle est obligatoire.',
        'nom_min' => 'Le nom du rôle doit contenir au moins :min caractères.',
        'nom_unique' => 'Ce nom de rôle existe déjà.',
        'description_max' => 'La description ne doit pas dépasser :max caractères.',
    ],

    'attributes' => [
        'nom' => 'nom',
        'description' => 'description',
    ],

];

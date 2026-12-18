<?php

return [
    'title' => 'Utilisateurs',
    'subtitle' => 'Gestion des utilisateurs',
    'new' => 'Nouveau',~
    'edit_title' => "Modifier l'utilisateur",
    'new_title' => 'Nouvel utilisateur',
    'close' => 'Fermer',
    'name' => 'Nom',
    'name_placeholder' => 'Entrez le nom...',
    'email' => 'Email',
    'email_placeholder' => "Entrez l'email...",
    'password' => 'Mot de passe',
    'partner' => 'Partenaire',
    'no_partner_internal' => '-- Aucun partenaire (Interne INS) --',
    'active' => 'Actif',
    'role' => 'Rôle',
    'select_role' => '-- Sélectionner un rôle --',
    'cancel' => 'Annuler',
    'update' => 'Mettre à jour',
    'save' => 'Enregistrer',
    'saving' => 'Enregistrement...',

    'messages' => [
        'deleted_success' => 'Utilisateur supprimé avec succès.',
        'updated_success' => 'Utilisateur mis à jour avec succès.',
        'created_success' => 'Utilisateur créé avec succès.',
        'unexpected_error' => 'Une erreur inattendue est survenue.',

        // Règles de validation
        'name_required' => "Le nom de l'utilisateur est obligatoire.",
        'name_min' => "Le nom de l'utilisateur doit contenir au moins :min caractères.",
        'name_unique' => "Ce nom d'utilisateur existe déjà.",
        'email_required' => "L'adresse email est obligatoire.",
        'email_max' => "L'adresse email ne doit pas dépasser :max caractères.",
        'password_required' => 'Le mot de passe est obligatoire.',
        'password_max' => 'Le mot de passe ne doit pas dépasser :max caractères.',
        'partenaire_required' => 'Le partenaire est obligatoire.',
        'partenaire_max' => 'Le partenaire ne doit pas dépasser :max caractères.',
        'active_boolean' => 'Le champ actif doit être vrai ou faux.',
        'role_required' => 'Le rôle est obligatoire.',
        'role_max' => 'Le rôle ne doit pas dépasser :max caractères.',
        'lang_required' => 'La langue est obligatoire.',
        'lang_max' => 'La langue ne doit pas dépasser :max caractères.',
    ],

    'attributes' => [
        'name' => 'nom',
        'email' => 'adresse email',
        'password' => 'mot de passe',
        'partenaire' => 'partenaire',
        'active' => 'actif',
        'role' => 'rôle',
        'lang' => 'langue',
    ],
];

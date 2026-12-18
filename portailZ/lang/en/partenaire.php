<?php

return [
    'edit_title' => 'Edit Partner',
    'new_title' => 'New Partner',
    'close' => 'Close',
    'name' => 'Name',
    'name_placeholder' => 'Enter name...',
    'description' => 'Description',
    'description_placeholder' => 'Enter description...',
    'sector' => 'Sector',
    'sector_placeholder' => 'Enter sector...',
    'status' => 'Status',
    'status_placeholder' => 'Enter status...',
    'focal_points' => 'Focal points',
    'focal_points_placeholder' => 'Enter focal points...',
    'cancel' => 'Cancel',
    'save' => 'Save',
    'update' => 'Update',
    'saving' => 'Saving...',
    'title' => 'Partners',
    'subtitle' => 'Partners management',
    'new' => 'New',

    'messages' => [
        'deleted_success' => 'Partner deleted successfully.',
        'updated_success' => 'Partner updated successfully.',
        'created_success' => 'Partner created successfully.',
        'unexpected_error' => 'An unexpected error occurred.',

        // Validation rules
        'nom_required' => 'The partner name is required.',
        'nom_min' => 'The partner name must be at least :min characters.',
        'nom_unique' => 'This partner name already exists.',
        'description_max' => 'The description may not be greater than :max characters.',
        'secteur_required' => 'The sector is required.',
        'secteur_max' => 'The sector may not be greater than :max characters.',
        'status_required' => 'The status is required.',
        'status_max' => 'The status may not be greater than :max characters.',
        'pointsfocaux_max' => 'The focal points may not be greater than :max characters.',
    ],

    'attributes' => [
        'nom' => 'name',
        'description' => 'description',
        'secteur' => 'sector',
        'status' => 'status',
        'pointsfocaux' => 'focal points',
    ],

    'columns' => [
        'nom' => 'Name',
        'description' => 'Description',
        'secteur' => 'Sector',
        'status' => 'Status',
        'pointsfocaux' => 'Focal Points',
        'created_at' => 'Created at',
    ],
];

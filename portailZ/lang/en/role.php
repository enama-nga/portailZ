<?php

return [
    'edit_title' => 'Edit Role',
    'new_title' => 'New Role',
    'close' => 'Close',
    'name' => 'Name',
    'name_placeholder' => 'Enter name...',
    'description' => 'Description',
    'description_placeholder' => 'Enter description...',
    'cancel' => 'Cancel',
    'update' => 'Update',
    'save' => 'Save',
    'saving' => 'Saving...',
    'title' => 'Roles',
    'subtitle' => 'Roles management',
    'new' => 'New',

    'messages' => [
        'deleted_success' => 'Role deleted successfully.',
        'updated_success' => 'Role updated successfully.',
        'created_success' => 'Role created successfully.',
        'unexpected_error' => 'An unexpected error occurred.',

         // Validation rules
        'nom_required' => 'The role name is required.',
        'nom_min' => 'The role name must be at least :min characters.',
        'nom_unique' => 'This role name already exists.',
        'description_max' => 'The description may not be greater than :max characters.',
    ],

    'attributes' => [
        'nom' => 'name',
        'description' => 'description',
    ],

    'columns' => [
        'nom' => 'Name',
        'description' => 'Description',
        'created_at' => 'Created at',
    ],
];

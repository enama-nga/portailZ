<?php

return [
    'menu' => 'Audit Log',
    'title' => 'Audit Log & Traceability',
    'subtitle' => 'Complete history of actions performed on the platform.',
    'columns' => [
        'date' => 'Date & Time',
        'user' => 'User',
        'action' => 'Action',
        'target' => 'Target Entity',
        'details' => 'Details',
        'ip' => 'IP Address',
    ],
    'actions' => [
        'created' => 'Created',
        'updated' => 'Updated',
        'deleted' => 'Deleted',
        'downloaded' => 'Downloaded',
        'login' => 'Login',
        'contact' => 'Contact message'

    ],
    'filter' => [
        'date_from' => 'From',
        'date_to' => 'To',
        'export_csv' => 'Export (CSV)',
        'reset' => 'Reset',
    ],
    
    'system' => 'System',
    'view_changes' => 'View changes',
    'old_values' => 'Old values',
    'new_values' => 'New values',
];

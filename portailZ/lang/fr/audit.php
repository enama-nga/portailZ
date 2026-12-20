<?php

return [
    'menu' => "Journal d'audit",
    'title' => "Journal d'audit & Traçabilité",
    'subtitle' => 'Historique complet des actions effectuées sur la plateforme.',
    'columns' => [
        'date' => 'Date & Heure',
        'user' => 'Utilisateur',
        'action' => 'Action',
        'target' => 'Élément concerné',
        'details' => 'Détails',
        'ip' => 'Adresse IP',
    ],
    'actions' => [
        'created' => 'Création',
        'updated' => 'Modification',
        'deleted' => 'Suppression',
        'downloaded' => 'Téléchargement',
        'login' => 'Connexion',
        'contact' => 'Message de contact',
    ],
    'filter' => [
        'date_from' => 'Du',
        'date_to' => 'Au',
        'export_csv' => 'Exporter (CSV)',
        'reset' => 'Réinitialiser',
    ],
    'system' => 'Système',
    'view_changes' => 'Voir les modifications',
    'old_values' => 'Anciennes valeurs',
    'new_values' => 'Nouvelles valeurs',
];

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
    ],
    'system' => 'Système',
    'view_changes' => 'Voir les modifications',
    'old_values' => 'Anciennes valeurs',
    'new_values' => 'Nouvelles valeurs',
];

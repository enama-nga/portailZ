<?php

return [
    'menu' => 'Contact',
    'title' => 'Contactez-nous',
    'subtitle' => "Une question sur le portail statistique, un dépôt de données ou un accès partenaire ? Écrivez-nous.",
    'back_home' => "Retour à l'accueil",

    'info' => [
        'title' => 'Coordonnées INS Cameroun',
        'address_label' => 'Adresse',
        'address_value' => 'Institut National de la Statistique, Yaoundé, Cameroun',
        'email_label' => 'Email',
        'email_value' => 'contact@ins-cameroun.cm',
        'hours_label' => 'Heures de service',
        'hours_value' => 'Lundi – Vendredi : 08h00 – 16h30',
    ],

    'form' => [
        'name' => 'Nom complet',
        'name_placeholder' => 'Entrez votre nom et prénom...',
        'email' => 'Adresse email',
        'email_placeholder' => 'exemple@domaine.cm',
        'organization' => 'Structure / Organisme',
        'organization_placeholder' => 'Ministère, agence, partenaire (optionnel)...',
        'subject' => 'Objet',
        'subject_placeholder' => 'Sélectionnez un sujet...',
        'subjects' => [
            'access' => 'Demande de création / modification de compte',
            'deposit' => 'Assistance sur un dépôt de données',
            'technical' => 'Problème technique sur le portail',
            'other' => 'Autre demande',
        ],
        'message' => 'Message',
        'message_placeholder' => 'Décrivez votre demande en détail...',
        'submit' => 'Envoyer le message',
        'sending' => 'Envoi en cours...',
    ],

    'messages' => [
        'sent_success' => 'Votre message a bien été envoyé. Notre équipe vous répondra dans les plus brefs délais.',
        'notif_title' => 'Nouveau message de contact',
        'notif_body' => ':name (:subject) a envoyé un message via le formulaire de contact.',
    ],
];

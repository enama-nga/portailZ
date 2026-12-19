<?php

return [
    'menu' => 'Contact',
    'title' => 'Contact Us',
    'subtitle' => 'Have a question about the statistical portal, a data deposit, or partner access? Write to us.',
    'back_home' => 'Back to home',

    'info' => [
        'title' => 'NIS Cameroon Contact Details',
        'address_label' => 'Address',
        'address_value' => 'National Institute of Statistics, Yaoundé, Cameroon',
        'email_label' => 'Email',
        'email_value' => 'contact@ins-cameroun.cm',
        'hours_label' => 'Service Hours',
        'hours_value' => 'Monday – Friday: 08:00 AM – 04:30 PM',
    ],

    'form' => [
        'name' => 'Full name',
        'name_placeholder' => 'Enter your full name...',
        'email' => 'Email address',
        'email_placeholder' => 'example@domain.cm',
        'organization' => 'Organization / Structure',
        'organization_placeholder' => 'Ministry, agency, partner (optional)...',
        'subject' => 'Subject',
        'subject_placeholder' => 'Select a subject...',
        'subjects' => [
            'access' => 'Account creation / update request',
            'deposit' => 'Data deposit assistance',
            'technical' => 'Technical issue on the portal',
            'other' => 'Other inquiry',
        ],
        'message' => 'Message',
        'message_placeholder' => 'Describe your request in detail...',
        'submit' => 'Send message',
        'sending' => 'Sending...',
    ],

    'messages' => [
        'sent_success' => 'Your message has been sent successfully. Our team will get back to you shortly.',
        'notif_title' => 'New contact message',
        'notif_body' => ':name (:subject) sent a message via the contact form.',
    ],
];

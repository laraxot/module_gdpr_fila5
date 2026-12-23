<?php

declare(strict_types=1);

return [
    'sections' => [
        'Informazioni Personali' => [
            'label' => 'Informazioni Personali',
            'heading' => 'Informazioni Personali',
        ],
        'Consenso Facoltativo' => [
            'heading' => 'Consenso Facoltativo',
        ],
    ],
    'fields' => [
        'first_name' => [
            'label' => 'First name',
            'placeholder' => '',
            'helper_text' => '',
            'description' => '',
            'tooltip' => '',
        ],
        'last_name' => [
            'label' => 'Last name',
            'placeholder' => '',
            'helper_text' => '',
            'description' => '',
            'tooltip' => '',
        ],
        'email' => [
            'label' => 'Email',
            'placeholder' => '',
            'helper_text' => '',
            'description' => '',
            'tooltip' => '',
        ],
        'third_party_consent' => [
            'description' => '',
            'label' => '',
            'tooltip' => '',
            'helper_text' => '',
        ],
        'already_registered' => [
            'description' => '',
            'label' => '',
            'tooltip' => '',
            'helper_text' => '',
        ],
    ],
    'actions' => [
        'hidePassword' => [
            'tooltip' => 'Nascondi password',
            'icon' => 'hidePassword',
            'label' => 'Nascondi password',
        ],
        'showPassword' => [
            'tooltip' => 'Mostra password',
            'icon' => 'showPassword',
            'label' => 'Mostra password',
        ],
    ],
    'label' => 'Register Widget',
    'plural_label' => 'Register Widget (Plurale)',
    'navigation' => [
        'name' => 'Register Widget',
        'plural' => 'Register Widget',
        'group' => [
            'name' => 'General',
            'description' => 'General Settings',
        ],
        'label' => 'Register Widget',
        'sort' => 1,
        'icon' => 'heroicon-o-collection',
    ],
];

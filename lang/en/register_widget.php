<?php

declare(strict_types=1);

return [
    'sections' => [
        'gdpr::register' => [
            'sections' => [
                'user_info' => [
                    'label' => 'gdpr::register.sections.user_info',
                    'heading' => 'gdpr::register.sections.user_info',
                ],
                'required_consents' => [
                    'label' => 'gdpr::register.sections.required_consents',
                    'heading' => 'gdpr::register.sections.required_consents',
                ],
                'optional_consents' => [
                    'label' => 'gdpr::register.sections.optional_consents',
                    'heading' => 'gdpr::register.sections.optional_consents',
                ],
            ],
        ],
        'Informazioni Personali' => [
            'label' => 'Informazioni  Personali',
            'heading' => 'Personal information',
        ],
        'Consenso Facoltativo' => [
            'heading' => 'Optional consent',
        ],
    ],
    'fields' => [
        'first_name' => [
<<<<<<< .merge_file_zEhcUW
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
=======
            'tooltip' => '',
        ],
        'last_name' => [
            'tooltip' => '',
        ],
        'email' => [
>>>>>>> .merge_file_hQis3I
            'tooltip' => '',
        ],
        'password' => [
            'tooltip' => '',
        ],
        'password_confirmation' => [
            'tooltip' => '',
        ],
        'privacy_policy_accepted' => [
            'tooltip' => '',
        ],
        'terms_accepted' => [
            'tooltip' => '',
        ],
        'data_processing_accepted' => [
            'tooltip' => '',
        ],
        'marketing_consent' => [
            'tooltip' => '',
        ],
        'profiling_consent' => [
            'tooltip' => '',
        ],
        'analytics_consent' => [
            'tooltip' => '',
        ],
        'third_party_consent' => [
<<<<<<< .merge_file_zEhcUW
            'label' => 'third_party_consent',
            'placeholder' => 'third_party_consent',
            'helper_text' => 'third_party_consent',
            'description' => '',
            'tooltip' => '',
        ],
        'already_registered' => [
            'label' => '',
=======
>>>>>>> .merge_file_hQis3I
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
    ],
    'navigation' => [
        'label' => 'Missing Navigation Label',
        'plural_label' => 'Missing Navigation Plural Label',
        'group' => 'Missing Group',
        'icon' => 'heroicon-o-puzzle-piece',
        'sort' => 100,
        'name' => 'Register widget',
        'plural' => 'Register widget',
    ],
    'label' => 'Missing Label',
    'plural_label' => 'Missing Plural label',
<<<<<<< .merge_file_zEhcUW
    'actions' => [
        'hidePassword' => [
            'tooltip' => 'Hide password',
            'icon' => 'hidePassword',
            'label' => 'Hide password',
        ],
        'showPassword' => [
            'tooltip' => 'Show password',
            'icon' => 'showPassword',
            'label' => 'Show password',
        ],
    ],
=======
>>>>>>> .merge_file_hQis3I
];

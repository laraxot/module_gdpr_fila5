<?php

declare(strict_types=1);

// Chiavi lette da EnumTrait: `gdpr::consent_type.values.<valore>.<attributo>`.
return [
    'values' => [
        'marketing_email' => [
            'label' => 'Marketing by email',
            'color' => 'info',
            'icon' => 'heroicon-o-envelope',
        ],
        'marketing_sms' => [
            'label' => 'Marketing by SMS',
            'color' => 'info',
            'icon' => 'heroicon-o-chat-bubble-left',
        ],
        'marketing_phone' => [
            'label' => 'Marketing by phone',
            'color' => 'info',
            'icon' => 'heroicon-o-phone',
        ],
        'privacy_policy' => [
            'label' => 'Privacy policy',
            'color' => 'primary',
            'icon' => 'heroicon-o-shield-check',
        ],
        'cookies' => [
            'label' => 'Cookies',
            'color' => 'gray',
            'icon' => 'heroicon-o-finger-print',
        ],
        'analytics' => [
            'label' => 'Analytics',
            'color' => 'gray',
            'icon' => 'heroicon-o-chart-bar',
        ],
        'personalization' => [
            'label' => 'Personalisation',
            'color' => 'gray',
            'icon' => 'heroicon-o-adjustments-horizontal',
        ],
        'third_party_sharing' => [
            'label' => 'Third-party sharing',
            'color' => 'warning',
            'icon' => 'heroicon-o-share',
        ],
        'data_transfer' => [
            'label' => 'Data transfer',
            'color' => 'warning',
            'icon' => 'heroicon-o-arrows-right-left',
        ],
        'terms_and_conditions' => [
            'label' => 'Terms and conditions',
            'color' => 'primary',
            'icon' => 'heroicon-o-document-text',
        ],
        'age_verification' => [
            'label' => 'Age verification',
            'color' => 'primary',
            'icon' => 'heroicon-o-identification',
        ],
        'research' => [
            'label' => 'Research',
            'color' => 'gray',
            'icon' => 'heroicon-o-beaker',
        ],
        'profiling' => [
            'label' => 'Profiling',
            'color' => 'warning',
            'icon' => 'heroicon-o-user-circle',
        ],
        'automated_decision_making' => [
            'label' => 'Automated decision-making',
            'color' => 'warning',
            'icon' => 'heroicon-o-cpu-chip',
        ],
    ],
];

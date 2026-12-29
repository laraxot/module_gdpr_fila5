<?php

declare(strict_types=1);

// Chiavi lette da EnumTrait: `gdpr::consent_type.values.<valore>.<attributo>`.
return [
    'values' => [
        'marketing_email' => [
            'label' => 'Marketing via email',
            'color' => 'info',
            'icon' => 'heroicon-o-envelope',
        ],
        'marketing_sms' => [
            'label' => 'Marketing via SMS',
            'color' => 'info',
            'icon' => 'heroicon-o-chat-bubble-left',
        ],
        'marketing_phone' => [
            'label' => 'Marketing telefonico',
            'color' => 'info',
            'icon' => 'heroicon-o-phone',
        ],
        'privacy_policy' => [
            'label' => 'Informativa sulla privacy',
            'color' => 'primary',
            'icon' => 'heroicon-o-shield-check',
        ],
        'cookies' => [
            'label' => 'Cookie',
            'color' => 'gray',
            'icon' => 'heroicon-o-finger-print',
        ],
        'analytics' => [
            'label' => 'Statistiche',
            'color' => 'gray',
            'icon' => 'heroicon-o-chart-bar',
        ],
        'personalization' => [
            'label' => 'Personalizzazione',
            'color' => 'gray',
            'icon' => 'heroicon-o-adjustments-horizontal',
        ],
        'third_party_sharing' => [
            'label' => 'Condivisione con terzi',
            'color' => 'warning',
            'icon' => 'heroicon-o-share',
        ],
        'data_transfer' => [
            'label' => 'Trasferimento dei dati',
            'color' => 'warning',
            'icon' => 'heroicon-o-arrows-right-left',
        ],
        'terms_and_conditions' => [
            'label' => 'Termini e condizioni',
            'color' => 'primary',
            'icon' => 'heroicon-o-document-text',
        ],
        'age_verification' => [
            'label' => 'Verifica dell\'età',
            'color' => 'primary',
            'icon' => 'heroicon-o-identification',
        ],
        'research' => [
            'label' => 'Ricerca',
            'color' => 'gray',
            'icon' => 'heroicon-o-beaker',
        ],
        'profiling' => [
            'label' => 'Profilazione',
            'color' => 'warning',
            'icon' => 'heroicon-o-user-circle',
        ],
        'automated_decision_making' => [
            'label' => 'Decisioni automatizzate',
            'color' => 'warning',
            'icon' => 'heroicon-o-cpu-chip',
        ],
    ],
];

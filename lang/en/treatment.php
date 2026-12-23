<?php

declare(strict_types=1);

return [
    'navigation' => [
        'name' => 'Trattamenti',
        'plural' => 'Trattamenti',
        'group' => [
            'name' => 'GDPR',
            'description' => 'Registro dei trattamenti dati',
        ],
        'label' => 'Registro Trattamenti',
        'sort' => '76',
        'icon' => 'gdpr-treatment',
    ],
    'fields' => [
        'name' => [
            'label' => 'Nome Trattamento',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'purpose' => [
            'label' => 'Finalità',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'legal_basis' => [
            'label' => 'Base Giuridica',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'data_categories' => [
            'label' => 'Categorie di Dati',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'retention_period' => [
            'label' => 'Periodo di Conservazione',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'security_measures' => [
            'label' => 'Misure di Sicurezza',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'data_transfers' => [
            'label' => 'Trasferimenti Dati',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'toggleColumns' => [
            'label' => 'toggleColumns',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'reorderRecords' => [
            'label' => 'reorderRecords',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'resetFilters' => [
            'label' => 'Reset filters',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'active' => [
            'label' => 'Active',
        ],
        'required' => [
            'label' => 'Required',
        ],
        'documentVersion' => [
            'label' => 'Document Version',
        ],
        'documentUrl' => [
            'label' => 'Document Url',
        ],
        'weight' => [
            'label' => 'Weight',
        ],
        'created_at' => [
            'label' => 'Created on',
        ],
        'updated_at' => [
            'label' => 'Updated on',
        ],
    ],
    'legal_bases' => [
        'consent' => 'Consenso',
        'contract' => 'Contratto',
        'legal_obligation' => 'Obbligo Legale',
        'vital_interests' => 'Interessi Vitali',
        'public_interest' => 'Interesse Pubblico',
        'legitimate_interests' => 'Interessi Legittimi',
    ],
    'label' => 'Missing Label',
    'plural_label' => 'Missing Plural label',
    'actions' => [
        'create' => [
            'label' => 'Create treatment',
        ],
        'edit' => [
            'label' => 'Edit treatment',
        ],
        'delete' => [
            'label' => 'Delete treatment',
        ],
        'logout' => [
            'tooltip' => '',
            'icon' => 'logout',
            'label' => 'Log out',
        ],
        'profile' => [
            'tooltip' => 'Profile',
            'icon' => 'profile',
            'label' => 'Profile',
        ],
        'applyFilters' => [
            'label' => 'Apply filters',
        ],
        'resetFilters' => [
            'label' => 'Reset filters',
        ],
        'openFilters' => [
            'label' => 'Filters',
        ],
        'applyTableColumnManager' => [
            'label' => 'Apply columns',
        ],
        'openColumnManager' => [
            'label' => 'Choose columns',
        ],
        'resetColumnManager' => [
            'label' => 'Reset columns',
        ],
        'reorderRecords' => [
            'label' => 'Reorder',
        ],
        'createAnother' => [
            'label' => 'Create & create another',
        ],
        'cancel' => [
            'label' => 'Cancel',
        ],
    ],
];

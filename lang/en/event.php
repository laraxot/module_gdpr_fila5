<?php

declare(strict_types=1);

return [
    'navigation' => [
        'name' => 'Eventi Privacy',
        'plural' => 'Eventi Privacy',
        'group' => [
            'name' => 'GDPR',
            'description' => 'Registro degli eventi relativi alla privacy',
        ],
        'label' => 'Eventi Privacy',
        'sort' => '27',
        'icon' => 'gdpr-event',
    ],
    'fields' => [
        'event_type' => [
            'label' => 'Tipo Evento',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'description' => [
            'label' => 'Descrizione',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'user' => [
            'label' => 'Utente',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'timestamp' => [
            'label' => 'Data e Ora',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'data' => [
            'label' => 'Dati',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'source' => [
            'label' => 'Sorgente',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'toggleColumns' => [
            'label' => 'Toggle Columns',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'reorderRecords' => [
            'label' => 'Reorder',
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
        'applyFilters' => [
            'label' => 'Apply filters',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'treatment_id' => [
            'label' => 'Treatment id',
        ],
        'subject_id' => [
            'label' => 'Subject id',
        ],
        'ip' => [
            'label' => 'Ip',
        ],
        'action' => [
            'label' => 'Action',
        ],
        'created_at' => [
            'label' => 'Created on',
        ],
        'updated_at' => [
            'label' => 'Updated on',
        ],
    ],
    'event_types' => [
        'consent_granted' => 'Consenso Concesso',
        'consent_withdrawn' => 'Consenso Revocato',
        'data_access' => 'Accesso ai Dati',
        'data_modified' => 'Dati Modificati',
        'data_deleted' => 'Dati Eliminati',
    ],
    'label' => 'Missing Label',
    'plural_label' => 'Missing Plural label',
    'actions' => [
        'create' => [
            'label' => 'Create event',
        ],
        'edit' => [
            'label' => 'Edit event',
        ],
        'delete' => [
            'label' => 'Delete event',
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
        'profile' => [
            'label' => 'Profile',
        ],
        'logout' => [
            'label' => 'Log out',
        ],
        'createAnother' => [
            'label' => 'Create & create another',
        ],
        'cancel' => [
            'label' => 'Cancel',
        ],
    ],
];

<?php

declare(strict_types=1);

return [
    'navigation' => [
        'name' => 'Profili Privacy',
        'plural' => 'Profili Privacy',
        'group' => [
            'name' => 'GDPR',
            'description' => 'Gestione dei profili di privacy degli utenti',
        ],
        'label' => 'Profili privacy',
        'sort' => 22,
        'icon' => 'gdpr-profile',
    ],
    'fields' => [
        'user' => [
            'label' => 'Utente',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'preferences' => [
            'label' => 'Preferenze',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'marketing_consent' => [
            'label' => 'Consenso Marketing',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'analytics_consent' => [
            'label' => 'Consenso Analytics',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'third_party_consent' => [
            'label' => 'Consenso Terze Parti',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'last_updated' => [
            'label' => 'Ultimo aggiornamento',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'applyFilters' => [
            'label' => 'Applica filtri',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'toggleColumns' => [
            'label' => 'Colonne',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'reorderRecords' => [
            'label' => 'Riordina',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'type' => [
            'label' => 'Tipo',
        ],
        'first_name' => [
            'label' => 'Nome',
        ],
        'last_name' => [
            'label' => 'Cognome',
        ],
        'full_name' => [
            'label' => 'Nome completo',
        ],
        'email' => [
            'label' => 'Email',
        ],
        'created_at' => [
            'label' => 'Creato il',
        ],
        'updated_at' => [
            'label' => 'Aggiornato il',
        ],
        'user_id' => [
            'label' => 'Utente',
        ],
        'updated_by' => [
            'label' => 'Aggiornato da',
        ],
        'created_by' => [
            'label' => 'Creato da',
        ],
        'deleted_at' => [
            'label' => 'Eliminato il',
        ],
        'deleted_by' => [
            'label' => 'Eliminato da',
        ],
        'is_active' => [
            'label' => 'Attivo',
        ],
    ],
    'preferences' => [
        'communication' => 'Preferenze Comunicazione',
        'data_retention' => 'Conservazione Dati',
        'data_sharing' => 'Condivisione Dati',
    ],
    'label' => 'Profilo',
    'plural_label' => 'Profili',
    'actions' => [
        'create' => [
            'label' => 'Crea profilo',
        ],
        'edit' => [
            'label' => 'Modifica profilo',
        ],
        'delete' => [
            'label' => 'Elimina profilo',
        ],
    ],
    'model' => [
        'label' => 'profilo privacy',
        'plural' => 'Profili privacy',
        'create' => 'Nuovo profilo privacy',
    ],
];

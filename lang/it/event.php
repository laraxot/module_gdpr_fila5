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
        'sort' => 27,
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
<<<<<<< .merge_file_7vq8H3
            'label' => 'ToggleColumns',
=======
>>>>>>> .merge_file_ZleRDH
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'reorderRecords' => [
<<<<<<< .merge_file_7vq8H3
            'label' => 'Riordina',
=======
>>>>>>> .merge_file_ZleRDH
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'resetFilters' => [
<<<<<<< .merge_file_7vq8H3
            'label' => 'Azzera filtri',
=======
>>>>>>> .merge_file_ZleRDH
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'applyFilters' => [
<<<<<<< .merge_file_7vq8H3
            'label' => 'Applica filtri',
=======
>>>>>>> .merge_file_ZleRDH
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'treatment_id' => [
<<<<<<< .merge_file_7vq8H3
            'label' => 'Treatment id',
=======
            'label' => 'treatment_id',
>>>>>>> .merge_file_ZleRDH
        ],
        'consent' => [
            'id' => [
                'label' => 'consent.id',
            ],
        ],
        'subject_id' => [
<<<<<<< .merge_file_7vq8H3
            'label' => 'Subject id',
        ],
        'ip' => [
            'label' => 'Ip',
        ],
        'action' => [
            'label' => 'Action',
        ],
        'created_at' => [
            'label' => 'Creato il',
        ],
        'updated_at' => [
            'label' => 'Aggiornato il',
=======
            'label' => 'subject_id',
        ],
        'ip' => [
            'label' => 'ip',
        ],
        'action' => [
            'label' => 'action',
        ],
        'created_at' => [
            'label' => 'created_at',
        ],
        'updated_at' => [
            'label' => 'updated_at',
>>>>>>> .merge_file_ZleRDH
        ],
    ],
    'event_types' => [
        'consent_granted' => 'Consenso Concesso',
        'consent_withdrawn' => 'Consenso Revocato',
        'data_access' => 'Accesso ai Dati',
        'data_modified' => 'Dati Modificati',
        'data_deleted' => 'Dati Eliminati',
    ],
    'label' => 'Evento',
    'plural_label' => 'Eventi',
    'actions' => [
        'create' => [
            'label' => 'Crea evento',
        ],
        'edit' => [
            'label' => 'Modifica evento',
        ],
        'delete' => [
            'label' => 'Elimina evento',
        ],
        'profile' => [
            'label' => 'profile',
        ],
        'logout' => [
            'label' => 'logout',
        ],
        'applyFilters' => [
            'label' => 'Applica filtri',
        ],
        'resetFilters' => [
            'label' => 'Azzera filtri',
        ],
        'openFilters' => [
            'label' => 'Filtri',
        ],
        'applyTableColumnManager' => [
            'label' => 'Applica colonne',
        ],
        'openColumnManager' => [
            'label' => 'Scegli colonne',
        ],
        'resetColumnManager' => [
            'label' => 'Ripristina colonne',
        ],
        'reorderRecords' => [
            'label' => 'Riordina',
        ],
        'profile' => [
            'label' => 'Profilo',
        ],
        'logout' => [
            'label' => 'Esci',
        ],
        'createAnother' => [
            'label' => 'Crea e aggiungi un altro',
        ],
        'cancel' => [
            'label' => 'Annulla',
        ],
    ],
];

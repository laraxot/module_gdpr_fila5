<?php

declare(strict_types=1);

return [
    'fields' => [
        'id' => [
            'label' => 'ID',
        ],
        'created_at' => [
            'label' => 'Creato il',
        ],
        'updated_at' => [
            'label' => 'Aggiornato il',
        ],
        'action' => [
            'label' => 'Azione',
        ],
        'subject_id' => [
            'label' => 'ID interessato',
        ],
        'consent_id' => [
            'label' => 'ID consenso',
        ],
        'treatment_id' => [
            'label' => 'ID trattamento',
        ],
        'consent' => [
            'id' => [
                'label' => 'ID consenso',
            ], 'treatment' => ['name' => ['label' => 'Trattamento']],
        ],
        'ip' => [
            'label' => 'Indirizzo IP',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'create',
        ],
        'layout' => [
            'label' => 'layout',
        ],
        'view' => [
            'label' => 'Visualizza',
        ],
        'edit' => [
            'label' => 'Modifica',
        ],
        'delete' => [
            'label' => 'Elimina',
        ],
    ],
    'table' => [
        'empty_heading' => 'Nessun evento privacy',
        'empty_description' => 'Non ci sono eventi da mostrare: crea il primo evento o rimuovi i filtri attivi.',
    ],
    'filters' => [
        'action' => [
            'label' => 'Azione',
        ],
        'treatment_id' => [
            'label' => 'Trattamento (ID)',
        ],
    ],
    'navigation' => [
        'icon' => 'heroicon-o-calendar-days',
    ],
];

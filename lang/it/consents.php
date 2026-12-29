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
        'treatment' => [
            'name' => [
                'label' => 'Trattamento',
            ],
        ],
        'subject_id' => [
            'label' => 'ID interessato',
        ],
        'accepted_at' => [
            'label' => 'Accettato il',
        ],
        'revoked_at' => [
            'label' => 'Revocato il',
        ],
        'type' => [
            'label' => 'Tipo',
        ],
        'ip_address' => [
            'label' => 'Indirizzo IP',
        ],
        'name' => [
            'label' => 'Nome',
        ],
    ],
    'actions' => [
        'delete' => [
            'tooltip' => '',
            'icon' => 'delete',
            'label' => 'Elimina',
        ],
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
    ],
    'table' => [
        'empty_heading' => 'Nessun consenso',
        'empty_description' => 'Non ci sono consensi da mostrare: crea il primo consenso o rimuovi i filtri attivi.',
    ],
    'filters' => [
        'treatment' => [
            'label' => 'Trattamento',
        ],
    ],
];

<?php

declare(strict_types=1);

return [
    'fields' => [
        'id' => [
            'label' => 'ID',
        ],
        'name' => [
            'label' => 'Nome',
        ],
        'created_at' => [
            'label' => 'Creato il',
        ],
        'active' => [
            'label' => 'Attivo',
        ],
        'required' => [
            'label' => 'Obbligatorio',
        ],
        'documentVersion' => [
            'label' => 'Versione documento',
        ],
        'documentUrl' => [
            'label' => 'URL documento',
        ],
        'weight' => [
            'label' => 'Peso',
        ],
        'updated_at' => [
            'label' => 'Aggiornato il',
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
        'empty_heading' => 'Nessun trattamento',
        'empty_description' => 'Non ci sono trattamenti da mostrare: crea il primo trattamento o rimuovi i filtri attivi.',
    ],
    'filters' => [
        'active' => [
            'label' => 'Attivo',
        ],
        'required' => [
            'label' => 'Obbligatorio',
        ],
    ],
    'navigation' => [
        'icon' => 'heroicon-o-shield-check',
    ],
];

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
        'first_name' => [
            'label' => 'Nome',
        ],
        'last_name' => [
            'label' => 'Cognome',
        ],
        'email' => [
            'label' => 'E-mail',
        ],
        'phone' => [
            'label' => 'Telefono',
        ],
        'is_active' => [
            'label' => 'Attivo',
        ],
        'type' => [
            'label' => 'Tipo',
        ],
        'full_name' => [
            'label' => 'Nome completo',
        ],
        'user_id' => [
            'label' => 'ID utente',
        ],
        'created_by' => [
            'label' => 'Creato da',
        ],
        'updated_by' => [
            'label' => 'Modificato da',
        ],
        'deleted_by' => [
            'label' => 'Eliminato da',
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
        'empty_heading' => 'Nessun profilo',
        'empty_description' => 'Non ci sono profili da mostrare: crea il primo profilo o rimuovi i filtri attivi.',
    ],
    'filters' => [
    ],
    'navigation' => [
        'icon' => 'heroicon-o-user-circle',
    ],
];

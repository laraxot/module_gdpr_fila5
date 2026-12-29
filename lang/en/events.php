<?php

declare(strict_types=1);

return [
    'fields' => [
        'id' => [
            'label' => 'ID',
        ],
        'created_at' => [
            'label' => 'Created on',
        ],
        'updated_at' => [
            'label' => 'Updated on',
        ],
        'consent' => ['id' => ['label' => 'Consent ID'], 'treatment' => ['name' => ['label' => 'Treatment']]],
        'treatment_id' => ['label' => 'Treatment ID'],
        'consent_id' => ['label' => 'Consent ID'],
        'subject_id' => ['label' => 'Data subject ID'],
        'ip' => [
            'label' => 'IP address',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Create',
        ],
        'view' => [
            'label' => 'View',
        ],
        'edit' => [
            'label' => 'Edit',
        ],
        'delete' => [
            'label' => 'Delete',
        ],
        'layout' => [
            'label' => 'Layout',
        ],
    ],
    'table' => [
        'empty_heading' => 'No privacy events',
        'empty_description' => 'There are no events to show: create the first event or clear the active filters.',
    ],
    'filters' => [
        'action' => [
            'label' => 'Action',
        ],
        'treatment_id' => [
            'label' => 'Treatment (ID)',
        ],
    ],
    'navigation' => [
        'icon' => 'heroicon-o-calendar-days',
    ],
];

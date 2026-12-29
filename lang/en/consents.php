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
        'subject_id' => ['label' => 'Data subject ID'],
        'ip_address' => [
            'label' => 'IP address',
        ],
        'name' => [
            'label' => 'Name',
        ],
        'type' => [
            'label' => 'Type',
        ],
    ],
    'actions' => [
        'delete' => [
            'tooltip' => '',
            'icon' => 'delete',
        ],
    ],
    'table' => [
        'empty_heading' => 'No consents',
        'empty_description' => 'There are no consents to show: create the first consent or clear the active filters.',
    ],
    'filters' => [
        'treatment' => [
            'label' => 'Treatment',
        ],
    ],
];

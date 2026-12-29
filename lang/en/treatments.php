<?php

declare(strict_types=1);

return [
    'fields' => [
        'id' => [
            'label' => 'ID',
        ],
        'name' => [
            'label' => 'Name',
        ],
        'created_at' => [
            'label' => 'Created on',
        ],
    ],
    'actions' => [
        'delete' => [
            'tooltip' => '',
            'icon' => 'delete',
        ],
    ],
    'table' => [
        'empty_heading' => 'No treatments',
        'empty_description' => 'There are no treatments to show: create the first treatment or clear the active filters.',
    ],
    'filters' => [
        'active' => [
            'label' => 'Active',
        ],
        'required' => [
            'label' => 'Required',
        ],
    ],
    'navigation' => [
        'icon' => 'heroicon-o-shield-check',
    ],
];

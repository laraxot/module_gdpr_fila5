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
        'name' => [
            'label' => 'Name',
        ],
    ],
    'actions' => [
        'delete' => [
            'tooltip' => '',
            'icon' => 'delete',
        ],
    ],
    'table' => [
        'empty_heading' => 'No profiles',
        'empty_description' => 'There are no profiles to show: create the first profile or clear the active filters.',
    ],
    'filters' => [
    ],
    'navigation' => [
        'icon' => 'heroicon-o-user-circle',
    ],
];

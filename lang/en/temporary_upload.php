<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Temporary uploads',
        'group' => 'Media',
        'icon' => 'heroicon-o-arrow-up-tray',
        'sort' => '96',
    ],
    'label' => 'Temporary upload',
    'plural_label' => 'Temporary uploads',
    'fields' => [
        'id' => [
            'label' => 'Identifier',
            'tooltip' => 'Unique identifier of the record',
            'helper_text' => '',
            'description' => '',
        ],
        'created_at' => [
            'label' => 'Created on',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'updated_at' => [
            'label' => 'Last modified',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Create temporary upload',
        ],
        'edit' => [
            'label' => 'Edit temporary upload',
        ],
        'delete' => [
            'label' => 'Delete temporary upload',
        ],
    ],
];

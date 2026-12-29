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
        'status' => [
            'label' => 'Status',
        ],
        'file_name' => [
            'label' => 'File name',
        ],
        'mime_type' => [
            'label' => 'Type',
        ],
        'file_size' => [
            'label' => 'Size',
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
        'empty_heading' => 'No temporary uploads',
        'empty_description' => 'There are no temporary uploads to show: clear the active filters.',
    ],
    'filters' => [
        'status' => [
            'label' => 'Status',
        ],
        'mime_type' => [
            'label' => 'MIME type',
        ],
    ],
    'navigation' => [
        'icon' => 'heroicon-o-arrow-up-tray',
    ],
    'options' => [
        'status' => [
            'uploading' => 'Uploading',
            'completed' => 'Completed',
            'failed' => 'Failed',
        ],
    ],
];

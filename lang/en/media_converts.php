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
        'format' => [
            'label' => 'Format',
        ],
        'codec_video' => [
            'label' => 'Codec video',
        ],
        'codec_audio' => [
            'label' => 'Codec audio',
        ],
        'percentage' => [
            'label' => 'Progress',
        ],
        'media_id' => [
            'label' => 'Media',
        ],
        'resolution' => [
            'label' => 'Resolution',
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
        'convert' => [
            'label' => 'Restart conversion',
        ],
    ],
    'table' => [
        'empty_heading' => 'No media conversions',
        'empty_description' => 'There is nothing to show: clear the active filters.',
    ],
    'filters' => [
        'format' => [
            'label' => 'Format',
        ],
        'codec_video' => [
            'label' => 'Video codec',
        ],
        'codec_audio' => [
            'label' => 'Audio codec',
        ],
    ],
];

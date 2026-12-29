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
        'format' => [
            'label' => 'Formato',
        ],
        'codec_video' => [
            'label' => 'Codec video',
        ],
        'codec_audio' => [
            'label' => 'Codec audio',
        ],
        'percentage' => [
            'label' => 'Avanzamento',
        ],
        'media_id' => [
            'label' => 'Media',
        ],
        'resolution' => [
            'label' => 'Risoluzione',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea',
        ],
        'layout' => [
            'label' => 'Layout',
        ],
        'view' => [
            'label' => 'Visualizza',
        ],
        'edit' => [
            'label' => 'Modifica',
        ],
        'convert' => [
            'label' => 'Riavvia la conversione',
        ],
        'delete' => [
            'label' => 'Elimina',
        ],
    ],
    'table' => [
        'empty_heading' => 'Nessuna conversione media',
        'empty_description' => 'Non ci sono elementi da mostrare: rimuovi i filtri attivi.',
    ],
    'filters' => [
        'format' => [
            'label' => 'Formato',
        ],
        'codec_video' => [
            'label' => 'Codec video',
        ],
        'codec_audio' => [
            'label' => 'Codec audio',
        ],
    ],
];

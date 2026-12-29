<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Temporäre Uploads',
        'group' => 'Medien',
        'icon' => 'heroicon-o-arrow-up-tray',
        'sort' => '96',
    ],
    'label' => 'Temporärer Upload',
    'plural_label' => 'Temporäre Uploads',
    'model' => [
        'label' => 'temporärer Upload',
        'plural' => 'Temporäre Uploads',
        'create' => 'Neuer Upload',
    ],
    'fields' => [
        'file_name' => [
            'label' => 'Datei',
        ],
        'file_size' => [
            'label' => 'Größe',
        ],
        'status' => [
            'label' => 'Status',
        ],
        'created_at' => [
            'label' => 'Hochgeladen am',
        ],
        'mime_type' => [
            'label' => 'Typ',
        ],
        'session_id' => [
            'label' => 'Sitzung',
        ],
        'user_id' => [
            'label' => 'Benutzer',
        ],
        'id' => [
            'label' => 'Id',
        ],
    ],
    'status_values' => [
        'uploading' => 'Wird hochgeladen',
        'completed' => 'Abgeschlossen',
        'failed' => 'Fehlgeschlagen',
    ],
    'empty_state' => [
        'heading' => 'Keine temporären Uploads',
        'description' => 'Sie erscheinen, wenn jemand eine Datei über ein Formular hochlädt, und verschwinden, wenn die Datei gespeichert wird oder abläuft.',
    ],
];

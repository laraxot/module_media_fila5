<?php

declare(strict_types=1);

return [
    'fields' => [
        'id' => [
            'label' => 'Id',
        ],
        'created_at' => [
            'label' => 'Caricato il',
        ],
        'updated_at' => [
            'label' => 'Aggiornato il',
        ],
        'folder' => [
            'label' => 'Cartella',
        ],
        'file_name' => [
            'label' => 'File',
        ],
        'mime_type' => [
            'label' => 'Formato',
        ],
        'file_size' => [
            'label' => 'Dimensione',
        ],
        'status' => [
            'label' => 'Stato',
        ],
        'session_id' => [
            'label' => 'Sessione',
        ],
        'user_id' => [
            'label' => 'Utente',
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
        'delete' => [
            'label' => 'Elimina',
        ],
    ],
    'table' => [
        'empty_heading' => 'Nessun caricamento temporaneo',
        'empty_description' => 'Non ci sono caricamenti temporanei da mostrare: rimuovi i filtri attivi.',
    ],
    'filters' => [
        'status' => [
            'label' => 'Stato',
        ],
        'mime_type' => [
            'label' => 'Formato',
        ],
    ],
    'navigation' => [
        'icon' => 'heroicon-o-arrow-up-tray',
    ],
    'options' => [
        'status' => [
            'uploading' => 'In caricamento',
            'completed' => 'Completato',
            'failed' => 'Fallito',
        ],
    ],
];

<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Caricamenti temporanei',
        'group' => 'Media',
        'icon' => 'heroicon-o-arrow-up-tray',
        'sort' => 96,
    ],
    'label' => 'Caricamento temporaneo',
    'plural_label' => 'Caricamenti temporanei',
    'fields' => [
        'id' => [
            'label' => 'Id',
            'tooltip' => 'Identificativo univoco del record',
            'helper_text' => '',
            'description' => '',
        ],
        'created_at' => [
            'label' => 'Data creazione',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'updated_at' => [
            'label' => 'Ultima modifica',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'value' => [
            'label' => 'Valore',
        ],
        'file_name' => [
            'label' => 'File',
        ],
        'file_size' => [
            'label' => 'Dimensione',
        ],
        'status' => [
            'label' => 'Stato',
        ],
        'mime_type' => [
            'label' => 'Tipo',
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
            'label' => 'Crea caricamento temporaneo',
        ],
        'edit' => [
            'label' => 'Modifica caricamento temporaneo',
        ],
        'delete' => [
            'label' => 'Elimina caricamento temporaneo',
        ],
        'createAnother' => [
            'label' => 'Crea e aggiungi un altro',
        ],
        'cancel' => [
            'label' => 'Annulla',
        ],
        'applyFilters' => [
            'label' => 'Applica filtri',
        ],
        'resetFilters' => [
            'label' => 'Azzera filtri',
        ],
        'applyTableColumnManager' => [
            'label' => 'Applica colonne',
        ],
        'openColumnManager' => [
            'label' => 'Scegli colonne',
        ],
        'resetColumnManager' => [
            'label' => 'Ripristina colonne',
        ],
    ],
    'model' => [
        'label' => 'caricamento temporaneo',
        'plural' => 'Caricamenti temporanei',
        'create' => 'Nuovo caricamento',
    ],
    'status_values' => [
        'uploading' => 'In caricamento',
        'completed' => 'Completato',
        'failed' => 'Fallito',
    ],
    'empty_state' => [
        'heading' => 'Nessun caricamento temporaneo',
        'description' => 'Compaiono quando qualcuno carica un file da un modulo e spariscono quando il file viene salvato o scade.',
    ],
];
